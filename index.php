<?php
require 'config.php';

/* ---------- 1) Load products + their options using the EAV tables ---------- */
$sql = "
    SELECT p.id, p.name, p.image, p.Price,
           o.Name  AS option_name,
           v.Value AS option_value
    FROM product p
    LEFT JOIN product_s_o_v      v   ON v.Product_ID       = p.id
    LEFT JOIN product_type_s_o   pso ON pso.ID             = v.Product_Type_S_O
    LEFT JOIN options            o   ON o.ID               = pso.Options
    ORDER BY p.id, pso.ID
";
$products = [];
foreach ($pdo->query($sql) as $row) {
    $id = $row['id'];
    if (!isset($products[$id])) {
        $products[$id] = [
            'id'      => $id,
            'name'    => $row['name'],
            'image'   => $row['image'],
            'price'   => $row['Price'],
            'options' => [],
        ];
    }
    if ($row['option_name'] !== null) {
        $products[$id]['options'][] = [$row['option_name'], $row['option_value']];
    }
}

/* ---------- 2) Build the cart from the session ---------- */
$cartItems = [];
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    if (isset($products[$pid])) {
        $p = $products[$pid];
        $cartItems[] = ['id' => $pid, 'name' => $p['name'], 'qty' => $qty, 'price' => $p['price']];
        $total += $p['price'] * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacy Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">

    <!-- ================= Products ================= -->
    <div class="products">
        <?php foreach ($products as $p): ?>
            <div class="card">
                <div class="card-title"><?= h($p['name']) ?></div>
                <img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>">
                <div class="price">$<?= h($p['price']) ?></div>

                <div class="options">
                    <?php foreach ($p['options'] as [$label, $value]): ?>
                        <div><?= h($label) ?>: <?= h($value) ?></div>
                    <?php endforeach; ?>
                </div>

                <form method="post" action="cart.php" class="add-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" class="qty">
                    <button type="submit" class="btn btn-orange">Add to cart</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= Shopping Cart ================= -->
    <div class="cart" id="cart">
        <div class="cart-header">
            <span>Shopping Cart</span>
            <form method="post" action="cart.php">
                <input type="hidden" name="action" value="empty">
                <button type="submit" class="btn-empty">Empty Cart</button>
            </form>
        </div>

        <?php if (empty($cartItems)): ?>
            <div class="cart-empty">Your cart is empty.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Name</th><th>Quantity</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td class="name"><?= h($item['name']) ?></td>
                        <td><?= (int)$item['qty'] ?></td>
                        <td>$<?= h($item['price']) ?></td>
                        <td>
                            <form method="post" action="cart.php">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="btn btn-orange">Remove Item</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="total"><strong>Total:</strong> $<?= h($total) ?></div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>

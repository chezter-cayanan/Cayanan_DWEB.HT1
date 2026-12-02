<?php 
$user = 'John'; 
$greet = 'Hello' . $user;

if ($user) {
    $greet = 'Welcome Back, ' . $user;
}

$product = 'Chocolate';
$cost = 10;
$totals = [];

for ($i = 1; $i <= 15; $i++){
    $subtotal = $cost * $i;
    $discount = ($subtotal / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>

<?php require 'header.php'; ?>

<p><? $greet ?></p>
<h2> <?= $product ?> Discounts</h2>

<table>
    <tr>
        <th>Packs</th>
        <th>Price</th>
    </tr>
    <?php foreach ($totals as $quantity => $price): ?>
        <tr>
            <td><?= $quantity ?> pack<?= ($quantity === 1) ? '' : 's' ?></td>
            <td>$<?= number_format($price, 2) ?></td>
        </tr>
        <?php endforeach; ?>
</table>

<?php include 'footer.php'; ?>

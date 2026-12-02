<?php 
$username = 'John'; 
$pagbati = 'Hello' . $username;
$offer = [
    'Chocolate',
    5,
    12,
    10
];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

require 'header.php';
?>

<div class="saving-product">
    Save $<? $saving ?>
</div>

<h2>Multi-Buy Offer</h2>
<p> <?$pagbati?> </p>
<p>Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> 
for $<?= $offer_price ?> <br> (usual price $<?= $reg_price ?>)</p>

<?php include 'footer.php'; ?>  

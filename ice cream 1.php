<?php
    $items = 3;
    $cost = 5;
    $subtotal = $cost * $items;
    $tax = ($subtotal/100) * 12;
    $total = $subtotal + $tax;
    $nutrition = [
        'fat' => 38,
        'sugar' => 51,
        'salt' => 0.25,
    ];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,
    initial-scale=1">
    <title>Chocolate Store</title>
</head>
<body>
    <h1>The Chocolate Store</h1>
    <h2>Nutrition (per 100g)</h2>
    <p>Fat: <?php echo $nutrition['fat']; ?>%</p>
    <p>Sugar: <?php echo $nutrition['sugar']; ?>%</p>
    <p>Salt: <?php echo $nutrition['salt']; ?>%</p>



    <h2>Shopping Cart</h2>
    <p>Items:<?= $items ?></p>
    <p>Cost per pack: P<?= $cost ?></p>
    <p>Subtotal: P<?= $subtotal ?></p>
    <p>Tax: P<?= $tax ?></p>
    <p>Total: P<?= $total ?></p>


</body>
</html>

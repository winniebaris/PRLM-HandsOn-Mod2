<!---
    Name: Baris, Winnie Anthonette D.
    Section: WD-201
    Date: Nov. 27, 2025
 --->


<?php
    $items = 3;
    $cost = 250;
    $subtotal = $cost * $items;
    $tax = ($subtotal/100) * 12;
    $total = $subtotal + $tax;
    $flavors = [
        'chocolate' => 50,
        'vanilla' => 50,
        'strawberry' => 50,
        'cookies and cream' => 50,
        'matcha' => 50,
    ];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,
    initial-scale=1">
    <title>Chocolate Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h1>The Ice Cream Parlor Co.</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="ice cewam.php">Ice Cream</a> |
        <a href="about.php">About</a> |
        <a href="contact.php">Contact</a> |

    </nav>
    <h2>Flavors</h2>
    <p>Chocolate: <?php echo $flavors['chocolate']; ?></p>
    <p>Vanilla: <?php echo $flavors['vanilla']; ?></p>
    <p>Strawberry: <?php echo $flavors['strawberry']; ?></p>
    <p>Cookies and Cream: <?php echo $flavors['cookies and cream']; ?></p>
    <p>Matcha: <?php echo $flavors['matcha']; ?></p>


    <h2>Shopping Cart</h2>
    <p>Items:<?= $items ?></p>
    <p>Cost per pack: ₱<?= $cost ?></p>
    <p>Subtotal: ₱<?= $subtotal ?></p>
    <p>Tax: ₱<?= $tax ?></p>
    <p>Total: ₱<?= $total ?></p>

    <?php include 'footer.php'; ?>
</body>
</html>


   

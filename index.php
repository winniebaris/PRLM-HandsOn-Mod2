<?php include 'header.php'; ?>

<?php
$packs = 5;
$price = 150;
?>

<h2>Prices for Multiple Packs</h2>
<p>
    <?php
    do {
        echo $packs;
        echo ' packs cost ₱';
        echo $price * $packs;
        echo '<br>';
        $packs--;
    } while ($packs > 0);
    ?>
</p>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,
        initial-scale=1">
        <title>Chocolate Store</title>
    </head>
    <body>
        <h1>The Ice Cream Parlor Co.</h1>

        <p>Welcome to The Ice Cream Parlor Co</P>

        <p>We are glad yo are here! Whether you're craving a classic scoop or just a cool place to hang out, you've come to the right spot. Every cone is made with love, laughter, and a little magic, because ice cream should always be an experience.
</p>
       
        <?php include 'footer.php'; ?>
    </body>
</html>



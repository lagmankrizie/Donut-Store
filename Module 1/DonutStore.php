<?php
$storeName = "The Donut Shop";
$taxRate = 0.05;

//Donut flavors and prices
$donuts = [
    "Glazed Donut" => 35,
    "Chocolate Frosted" => 35,
    "Strawberry Frosted" => 35,
    "Sprinkle Donut" => 35,
    "Choco Butternut Donut" => 40
];

//Stocks
$stocks = [
    "Glazed Donut" => "10",
    "Chocolate Frosted" => "10",
    "Strawberry Frosted" => "8",
    "Sprinkle Donut" => "8",
    "Choco Butternut Donut" => "15"
];

//Best-sellers
$bestsellers = ["Glazed Donut", "Choco Butternut Donut"];

//Orders
$orders = ["Glazed Donut", "Choco Butternut Donut"];

// Calculations
$subtotal = $donuts[$orders[0]] + $donuts[$orders[1]];
$tax = $subtotal * $taxRate;
$total = $subtotal + $tax;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>The Donut Store</title>
        <link rel ="stylesheet" href ="styles.css">
    </head>
<body>
    <h1>Welcome to <?= $storeName ?></h1>

    <h2>Available Donuts</h2>
    <p>Glazed Donut - ₱<?= $donuts["Glazed Donut"] ?></p>
    <p>Chocolate Frosted - ₱<?= $donuts["Chocolate Frosted"] ?></p>
    <p>Strawberry Frosted - ₱<?= $donuts["Strawberry Frosted"] ?></p>
    <p>Sprinkle Donut - ₱<?= $donuts["Sprinkle Donut"] ?></p>
    <p>Choco Butternut Donut - ₱<?= $donuts["Choco Butternut Donut"] ?></p>

    <h2>Stock Availability</h2>
    <p>Glazed Donut: <?= $stocks["Glazed Donut"] ?></p>
    <p>Chocolate Frosted: <?= $stocks["Chocolate Frosted"] ?></p>
    <p>Strawberry Frosted: <?= $stocks["Strawberry Frosted"] ?></p>
    <p>Sprinkle Donut: <?= $stocks["Sprinkle Donut"] ?></p>
    <p>Choco Butternut Donut: <?= $stocks["Choco Butternut Donut"] ?></p>

    <h2>Customer Favorites</h2>
    <p><i><?= $bestsellers[0] ?> and <?= $bestsellers[1] ?></i></p>

    <h2>Your Shopping Cart</h2>
    <p><?= $orders[0] ?> — ₱<?= $donuts[$orders[0]] ?></p>
    <p><?= $orders[1] ?> — ₱<?= $donuts[$orders[1]] ?></p>

    <p>Items: <?= count($orders) ?></p>
    <p>Subtotal: ₱<?= $subtotal ?></p>
    <p>Tax (5%): ₱<?= $tax ?></p>
    <p>Total: ₱<?= $total ?></p>

</body>
</html>

<?php

require_once 'Inventory.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemName = trim($_POST["item_name"] ?? "");
    $quantity = trim($_POST["quantity"] ?? "");
    $supplier = trim($_POST["supplier"] ?? "");
    $category = trim($_POST["category"] ?? "");

    // Check for empty fields
    if ($itemName == "" || $quantity == "" || $supplier == "" || $category == "") {
        $message = "Please fill in all fields.";

    // Check that quantity is a valid number
    } elseif (!filter_var($quantity, FILTER_VALIDATE_INT) || $quantity < 1) {
        $message = "Quantity must be a valid number greater than 0.";

    } else {

        $inventory = new Inventory();

        $result = $inventory->addItem(
            $itemName,
            $quantity,
            $supplier,
            $category
        );

        if ($result == "success") {
            $message = "Item added successfully!";
        } elseif ($result == "duplicate") {
            $message = "This item already exists for this supplier.";
        } else {
            $message = "An error occurred while adding the item.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Warehouse Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Warehouse Inventory System</h1>

    <?php if ($message != ""): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Item Name:</label><br>
        <input type="text" name="item_name" required>
        <br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" min="1" required>
        <br><br>

        <label>Supplier:</label><br>
        <input type="text" name="supplier" required>
        <br><br>

        <label>Category:</label><br>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <option value="Electronics">Electronics</option>
            <option value="Furniture">Furniture</option>
            <option value="Food">Food</option>
            <option value="Clothing">Clothing</option>
            <option value="Other">Other</option>
        </select>

        <br><br>

        <button type="submit">Add Item</button>

    </form>

    <br>

    <a href="search.php">Search Inventory</a>

    <br><br>

    <a href="export.php">Export Inventory to CSV</a>

</div>

</body>
</html>
<?php

require_once 'Inventory.php';

$results = [];
$supplier = "";

if (isset($_GET["supplier"])) {

    $supplier = trim($_GET["supplier"]);

    if ($supplier != "") {
        $inventory = new Inventory();
        $results = $inventory->searchBySupplier($supplier);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Search Inventory</h1>

    <form method="GET" action="search.php">

        <label>Supplier:</label><br>

        <input
            type="text"
            name="supplier"
            value="<?php echo htmlspecialchars($supplier); ?>"
            required
        >

        <button type="submit">Search</button>

    </form>

    <br>

    <a href="index.php">Back to Inventory Form</a>

    <hr>

    <?php if ($supplier != ""): ?>

        <h2>Search Results</h2>

        <?php if (count($results) > 0): ?>

            <table border="1" cellpadding="8">

                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Supplier</th>
                    <th>Category</th>
                    <th>Date Added</th>
                </tr>

                <?php foreach ($results as $item): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($item["id"]); ?></td>

                        <td><?php echo htmlspecialchars($item["item_name"]); ?></td>

                        <td><?php echo htmlspecialchars($item["quantity"]); ?></td>

                        <td><?php echo htmlspecialchars($item["supplier"]); ?></td>

                        <td><?php echo htmlspecialchars($item["category"]); ?></td>

                        <td><?php echo htmlspecialchars($item["created_at"]); ?></td>
                    </tr>

                <?php endforeach; ?>

            </table>

        <?php else: ?>

            <p>No items found for this supplier.</p>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
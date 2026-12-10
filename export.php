<?php

require_once 'Inventory.php';

try {

    $inventory = new Inventory();

    $items = $inventory->getAllItems();

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="inventory_export.csv"');

    $output = fopen('php://output', 'w');

    // CSV headings
    fputcsv($output, [
        'ID',
        'Item Name',
        'Quantity',
        'Supplier',
        'Category',
        'Date Added'
    ]);

    // Add inventory records
    foreach ($items as $item) {

        fputcsv($output, [
            $item['id'],
            $item['item_name'],
            $item['quantity'],
            $item['supplier'],
            $item['category'],
            $item['created_at']
        ]);
    }

    fclose($output);

} catch (Exception $e) {

    echo "Error exporting inventory: " . $e->getMessage();

}

?>
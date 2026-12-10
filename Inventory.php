<?php

require_once 'Database.php';

class Inventory
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Check if the item already exists for the same supplier
    public function itemExists($itemName, $supplier)
    {
        $sql = "SELECT id FROM warehouse_items
                WHERE item_name = ? AND supplier = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$itemName, $supplier]);

        return $stmt->fetch() !== false;
    }

    // Add a new inventory item
    public function addItem($itemName, $quantity, $supplier, $category)
    {
        try {

            $this->db->beginTransaction();

            // Prevent duplicates
            if ($this->itemExists($itemName, $supplier)) {
                $this->db->rollBack();
                return "duplicate";
            }

            // Insert into database
            $sql = "INSERT INTO warehouse_items
                    (item_name, quantity, supplier, category)
                    VALUES (?, ?, ?, ?)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $itemName,
                $quantity,
                $supplier,
                $category
            ]);

            // Save a backup copy to CSV
            $file = 'backup.csv';

            $handle = fopen($file, 'a');

            if ($handle === false) {
                throw new Exception("Could not open backup.csv");
            }

            fputcsv($handle, [
                $itemName,
                $quantity,
                $supplier,
                $category
            ]);

            fclose($handle);

            $this->db->commit();

            return "success";

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return "error";
        }
    }

    // Search inventory by supplier
    public function searchBySupplier($supplier)
    {
        $sql = "SELECT * FROM warehouse_items
                WHERE supplier LIKE ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%" . $supplier . "%"]);

        return $stmt->fetchAll();
    }

    // Get all inventory items
    public function getAllItems()
    {
        $sql = "SELECT * FROM warehouse_items
                ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

?>
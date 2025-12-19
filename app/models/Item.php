<?php
// app/models/Item.php

class Item {
    private $_db;

    public function __construct() {
        $this->_db = Database::getInstance()->getConnection();
    }

    public function getAllItems() {
        $stmt = $this->_db->query("SELECT * FROM items");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getItemBySlug($slug) {
        $stmt = $this->_db->prepare("SELECT * FROM items WHERE slug = :slug");
        $stmt->execute([':slug' => $slug]);
        $item = $stmt->fetch(PDO::FETCH_OBJ);

        if ($item) {
            // Get images
            $imgStmt = $this->_db->prepare("SELECT * FROM item_images WHERE item_id = :item_id");
            $imgStmt->execute([':item_id' => $item->id]);
            $item->images = $imgStmt->fetchAll(PDO::FETCH_OBJ);

            // Get attributes
            $attrStmt = $this->_db->prepare("SELECT * FROM item_attributes WHERE item_id = :item_id");
            $attrStmt->execute([':item_id' => $item->id]);
            $attributes = $attrStmt->fetchAll(PDO::FETCH_OBJ);
            
            $item->services = [];
            $item->attractions = [];
            $item->activities = [];
            $item->highlights = [];

            foreach ($attributes as $attr) {
                $type = $attr->type . 's'; // e.g. 'service' -> 'services'
                if (property_exists($item, $type)) {
                    $item->{$type}[] = $attr->value;
                }
            }

            // Get packages
            $pkgStmt = $this->_db->prepare("SELECT * FROM item_packages WHERE item_id = :item_id");
            $pkgStmt->execute([':item_id' => $item->id]);
            $item->packages = $pkgStmt->fetchAll(PDO::FETCH_OBJ);
        }

        return $item;
    }
}
?>
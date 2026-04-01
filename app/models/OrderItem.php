<?php 
class OrderItem
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO order_items (order_id, menu_id, quantity, price)
                VALUES (:order_id, :menu_id, :quantity, :price)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }
}
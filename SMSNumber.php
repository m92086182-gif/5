<?php
require_once 'config/database.php';

class SMSNumber {
    private $conn;
    private $table = 'sms_numbers';

    public $id;
    public $client_id;
    public $number_prefix;
    public $number_value;
    public $range_type;
    public $my_payterm;
    public $my_payout;
    public $limits;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (client_id, number_prefix, number_value, range_type, my_payterm, my_payout, limits) 
                  VALUES (:client_id, :number_prefix, :number_value, :range_type, :my_payterm, :my_payout, :limits)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':client_id', $data['client_id']);
        $stmt->bindParam(':number_prefix', $data['prefix']);
        $stmt->bindParam(':number_value', $data['number']);
        $stmt->bindParam(':range_type', $data['range_type']);
        $stmt->bindParam(':my_payterm', $data['my_payterm']);
        $stmt->bindParam(':my_payout', $data['my_payout']);
        $stmt->bindParam(':limits', $data['limits']);
        
        return $stmt->execute();
    }

    public function getByClient($client_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE client_id = :client_id 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resetCounters($client_id) {
        // هنا يمكنك إضافة منطق تصفير العدادات
        // هذا يعتمد على كيفية تخزينك للعدادات
        return true;
    }
}
?>
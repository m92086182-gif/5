<?php
require_once 'config/database.php';

class Client {
    private $conn;
    private $table = 'clients';

    public $id;
    public $user_id;
    public $full_name;
    public $company_name;
    public $contact_number;
    public $skype_id;
    public $address;
    public $country;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($admin_id, $client_data) {
        // بدء المعاملة
        $this->conn->beginTransaction();
        
        try {
            // أولاً: إنشاء مستخدم للعميل
            $user_query = "INSERT INTO users (username, password, email, user_type) 
                          VALUES (:username, :password, :email, 'client')";
            
            $user_stmt = $this->conn->prepare($user_query);
            
            $hashed_password = password_hash($client_data['password'], PASSWORD_DEFAULT);
            
            $user_stmt->bindParam(':username', $client_data['username']);
            $user_stmt->bindParam(':password', $hashed_password);
            $user_stmt->bindParam(':email', $client_data['email']);
            
            $user_stmt->execute();
            $user_id = $this->conn->lastInsertId();
            
            // ثانياً: إنشاء العميل
            $client_query = "INSERT INTO " . $this->table . " 
                            (user_id, full_name, company_name, contact_number, skype_id, address, country) 
                            VALUES (:user_id, :full_name, :company_name, :contact_number, :skype_id, :address, :country)";
            
            $client_stmt = $this->conn->prepare($client_query);
            $client_stmt->bindParam(':user_id', $user_id);
            $client_stmt->bindParam(':full_name', $client_data['name']);
            $client_stmt->bindParam(':company_name', $client_data['cname']);
            $client_stmt->bindParam(':contact_number', $client_data['contact']);
            $client_stmt->bindParam(':skype_id', $client_data['skype']);
            $client_stmt->bindParam(':address', $client_data['address']);
            $client_stmt->bindParam(':country', $client_data['country']);
            
            $client_stmt->execute();
            $client_id = $this->conn->lastInsertId();
            
            // ثالثاً: تسجيل النشاط
            $activity_query = "INSERT INTO user_activity (user_id, activity_type, description, client_id) 
                              VALUES (:admin_id, 'create_client', :description, :client_id)";
            
            $activity_stmt = $this->conn->prepare($activity_query);
            $description = "قام بإنشاء عميل جديد: " . $client_data['name'];
            $activity_stmt->bindParam(':admin_id', $admin_id);
            $activity_stmt->bindParam(':description', $description);
            $activity_stmt->bindParam(':client_id', $client_id);
            $activity_stmt->execute();
            
            // تأكيد المعاملة
            $this->conn->commit();
            
            return array('user_id' => $user_id, 'client_id' => $client_id);
            
        } catch (Exception $e) {
            // التراجع عن المعاملة في حالة الخطأ
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function getAll() {
        $query = "SELECT c.*, u.username, u.email, u.is_active 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT c.*, u.username, u.email, u.is_active 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  WHERE c.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET full_name = :full_name, 
                      company_name = :company_name,
                      contact_number = :contact_number,
                      skype_id = :skype_id,
                      address = :address,
                      country = :country 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':full_name', $data['name']);
        $stmt->bindParam(':company_name', $data['cname']);
        $stmt->bindParam(':contact_number', $data['contact']);
        $stmt->bindParam(':skype_id', $data['skype']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':country', $data['country']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
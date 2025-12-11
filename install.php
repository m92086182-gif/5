<?php
// ملف التثبيت - يجب حذفه بعد الاستخدام
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db_host = $_POST['db_host'];
    $db_name = $_POST['db_name'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];
    $admin_email = $_POST['admin_email'];
    
    try {
        // الاتصال بقاعدة البيانات
        $conn = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // إنشاء قاعدة البيانات
        $conn->exec("CREATE DATABASE IF NOT EXISTS $db_name");
        $conn->exec("USE $db_name");
        
        // تنفيذ SQL الموجود في database.sql
        $sql = file_get_contents('database.sql');
        $conn->exec($sql);
        
        // إنشاء ملف الإعدادات
        $config_content = "<?php
class Database {
    private \$host = \"$db_host\";
    private \$db_name = \"$db_name\";
    private \$username = \"$db_user\";
    private \$password = \"$db_pass\";
    private \$conn;

    public function getConnection() {
        \$this->conn = null;

        try {
            \$this->conn = new PDO(
                \"mysql:host=\" . \$this->host . \";dbname=\" . \$this->db_name,
                \$this->username,
                \$this->password
            );
            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->conn->exec(\"set names utf8\");
        } catch(PDOException \$exception) {
            echo \"Connection error: \" . \$exception->getMessage();
        }

        return \$this->conn;
    }
}
?>";
        
        file_put_contents('config/database.php', $config_content);
        
        // إنشاء المستخدم المسؤول
        $hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, user_type) 
                               VALUES (:username, :password, :email, 'admin')");
        $stmt->execute([
            ':username' => $admin_user,
            ':password' => $hashed_password,
            ':email' => $admin_email
        ]);
        
        echo "Installation completed successfully!";
        
        // حذف ملف التثبيت
        unlink(__FILE__);
        
    } catch(PDOException $e) {
        echo "Installation failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Express SMS Installation</title>
</head>
<body>
    <h1>Express SMS Installation</h1>
    <form method="POST">
        <h2>Database Configuration</h2>
        <input type="text" name="db_host" placeholder="Database Host" value="localhost" required><br>
        <input type="text" name="db_name" placeholder="Database Name" value="express_sms" required><br>
        <input type="text" name="db_user" placeholder="Database User" value="root" required><br>
        <input type="password" name="db_pass" placeholder="Database Password"><br>
        
        <h2>Admin Account</h2>
        <input type="text" name="admin_user" placeholder="Admin Username" value="Expresssms" required><br>
        <input type="password" name="admin_pass" placeholder="Admin Password" value="administration#8qwF481" required><br>
        <input type="email" name="admin_email" placeholder="Admin Email" required><br>
        
        <button type="submit">Install</button>
    </form>
</body>
</html>
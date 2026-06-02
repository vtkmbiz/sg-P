<?php 
   // phpinfo();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$host = "yamabiko.proxy.rlwy.net";
$port = "43555";
$dbname = "railway";
$username = "root";
$password = "hoBMCwXqwznphMsxVpSyAnqjKrhCqkpP";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        ]
    );

   // $sql = file_get_contents($sqlFile);

    
 

 //  $sql2 = "INSERT INTO users (name,username, password,role) VALUES ('admin','admin','$2a$10$/w03O1DX7iQipkCzf07OXuPrVukVN8uG7QQAEEvP3XzHBr8oYG2Ri','owner')";


 // $stmt2 = $pdo->query($sql2);
// // echo "User added successfully!";
  
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($users);
    echo "</pre>";

    echo "Connected Successfully!";
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}

 ?>

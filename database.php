<<<<<<< HEAD
<?php
$host = "localhost";
$dbname = "login_db"; // Your database name
$username = "root";   // XAMPP default username
$password = "";       // XAMPP default password (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Make sure $pdo is available globally
   
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>







=======
<?php
$host = "localhost";
$dbname = "asiabv"; // Your database name
$username = "root";   // XAMPP default username
$password = "";       // XAMPP default password (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Make sure $pdo is available globally
   
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>







>>>>>>> 5625703d338a200ea1ca3fb0d645303cae4c941f

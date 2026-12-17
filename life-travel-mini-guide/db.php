
<?php
$host = "localhost";
$dbname = "life_travel_guide";
$username = "root";
$password = ""; // Default WAMP MySQL password may be empty

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die("Database connection failed. Please check your WAMP and database settings.");
}
?>

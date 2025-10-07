<?php
$host = 'localhost'; 
$dbname = 'db-contamor';
$username = 'usr-contamor'; 
$password = 'mw7tA9(B3zxJ'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

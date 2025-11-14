<?php
$servername = "localhost";
$username = "root";  // seu usuário do DB
$password = "";      // sua senha do DB
$dbname = "nexusalerta_db"; // seu banco de dados

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
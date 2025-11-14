<?php
// Inicia sessão apenas se ainda não tiver sido iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexão com banco de dados
$conn = new mysqli("localhost", "root", "", "nexusalerta_db");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>

<?php
// Configurações do seu banco de dados real
$host = '127.0.0.1'; 
$db   = 'agro'; // Ajustado para o nome do seu banco de dados do print
$user = 'root';        
$pass = '';            
$charset = 'utf8mb4';

$sgbd = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     $pdo = new PDO($sgbd, $user, $pass);
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
     die("Erro ao conectar com o Banco de Dados: " . $e->getMessage());
}
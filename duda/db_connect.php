<?php
// Configurações do Banco de Dados
$host = 'localhost';    // Geralmente 'localhost'
$dbname = 'mente_em_foco_db'; // O nome do banco que você criou
$username = 'root';     // Seu usuário do MySQL (padrão do XAMPP)
$password = '323099';         // Sua senha do MySQL (padrão do XAMPP é em branco)

try {
    // Cria a conexão PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Define o modo de erro do PDO para exceção
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Define o modo de busca padrão para associativo
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Em caso de erro na conexão, exibe a mensagem
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
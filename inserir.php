<?php 

require "conexao.php"; 
$nome = $_POST['nome']; 
$email = $_POST['email']; 
$idade = $_POST['idade']; 

$sql = $pdo->prepare("INSERT INTO alunos (nome, email, idade) VALUES (?, ?, ?)"); 

$sql->execute([$nome, $email, $idade]); 

echo "Registro inserido com sucesso!";
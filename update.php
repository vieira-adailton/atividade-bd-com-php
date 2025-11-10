<?php require "conexao.php"; 
include "Biblioteca.php";

$novoEmail = $_POST['email']; 
$id;

$sql = $pdo->prepare("UPDATE alunos SET email = ? WHERE id = ?"); 
$sql->execute([$novoEmail, $id]); echo "Registro atualizado com sucesso!"; 



?>


<form method="post" action="update.php">
    <br><br><input type="submit" value="Alterar">
</form>
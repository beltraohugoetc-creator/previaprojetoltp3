<?php
/**
* View para listar todos os usuários cadastrados
*/
// Importa as classes necessárias
require_once '../model/dao/UsuarioDAO.php';
// Instancia o DAO e busca todos os usuários
$usuarioDAO = new UsuarioDAO();
$usuarios = $usuarioDAO->listarUsuarios();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <title>Listar Usuários</title>
</head>
<body>
 <h1>Lista de Usuários</h1>
 <!-- Tabela para exibir os usuários -->
 <table border="1">
 <tr>
 <th>ID</th>
 <th>Nome</th>
 <th>Email</th>
 </tr>
 <?php
 // Percorre o array de usuários e exibe cada um em uma linha
 foreach ($usuarios as $usuario) {
 echo "<tr>";
 echo "<td>" . $usuario['id'] . "</td>";
 echo "<td>" . $usuario['nome'] . "</td>";
 echo "<td>" . $usuario['email'] . "</td>";
 echo "</tr>";
 }
 ?>
 </table>
 <br>
 <!-- Link para voltar ao menu principal -->
 <a href="../index.php">Voltar ao Menu</a>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro - Sistema MVC</title>
</head>
<body>
<h1>Novo Cadastro de Usuário</h1>
<form action="../control/CadastroUsuarioControl.php" method="post">
<label>Nome Completo:</label><br>
<input type="text" name="nome" required><br><br>
<label>E-mail:</label><br>
<input type="email" name="email" required><br><br>
<label>Senha:</label><br>
<input type="password" name="senha" required><br><br>
<button type="submit">Gravar Dados</button>
</form>
<a href="../index.php">
<button type="button">Voltar</button>
</a>
</body>
</html>
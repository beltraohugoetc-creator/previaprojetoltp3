<?php
/**
* Classe UsuarioDAO - Data Access Object
* Responsável por realizar operações no banco de dados relacionadas ao usuário
*/
require_once 'Conexao.php';
require_once __DIR__ . '/../dto/UsuarioDTO.php';
class UsuarioDAO {
/**
* Método para cadastrar um novo usuário no banco de dados
* @param UsuarioDTO $usuarioDTO Objeto contendo os dados do usuário
* @return bool Retorna true se cadastrado com sucesso
*/
public function cadastrarUsuario(UsuarioDTO $usuarioDTO) {
try {
// Obtém a conexão
$pdo = Conexao::getConexao();
// Prepara a query SQL com Prepared Statements
$sql = "INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
// Vincula os parâmetros
$sql = "INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $usuarioDTO->getNome());
$stmt->bindValue(2, $usuarioDTO->getEmail());
$stmt->bindValue(3, md5($usuarioDTO->getSenha()));
// Executa a query
return $stmt->execute();
} catch (PDOException $e) {
// Captura erro e retorna false
echo "Erro ao cadastrar: " . $e->getMessage();
return false;
}
}
/**
* Método para listar todos os usuários
* @return array Retorna array com todos os usuários
*/
public function listarUsuarios() {
try {
$pdo = Conexao::getConexao();
$sql = "SELECT id, nome, email FROM usuario";
$stmt = $pdo->prepare($sql);
$stmt->execute();
return $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
echo "Erro ao listar: " . $e->getMessage();
return [];
}
}
}
?>
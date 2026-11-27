<?php
require_once __DIR__ . '/../config/Database.php';
class Cadastro {
    private $db;
    public function __construct() {
        $this->db = Database::getConnection(); // Conecta ao banco.
    }
    public function listar() {
        $stnt = $this->db->query("SELECT * FROM cadastros ORDER BY id ASC");
        return $stnt->fetchAll(); // Retorna todos.
    }
    public function salvar(array $values) {
        // Os nomes dos parâmetros devem coincidir com as chaves do array.
        $sql = "INSERT INTO cadastros (nome, cnpj, descricao, quantidade, valor, data_inicio, data_evento, ativo)
                VALUES (:nome, :cnpj, :descricao, :quantidade, :valor, :data_inicio, :data_evento, :ativo)";
        $stnt = $this->db->prepare($sql);
        return $stnt->execute($values);
    }
    public function atualizar(array $values, int $id) {
        $sql = "UPDATE cadastros SET nome=:nome, cnpj=:cnpj, descricao=:descricao,
                quantidade=:quantidade, valor=:valor, data_inicio=:data_inicio,
                data_evento=:data_evento, ativo=:ativo WHERE id=:id";
        $values['id'] = $id; // Identifica o registro a editar.
        $stnt = $this->db->prepare($sql);
        return $stnt->execute($values);
    }
    public function buscarPorId(int $id) {
        $stnt = $this->db->prepare("SELECT * FROM cadastros WHERE id=:id");
        $stnt->execute(['id'=>$id]);
        return $stnt->fetch(); // Retorna um registro.
    }
    public function excluir(int $id) {
        $stnt = $this->db->prepare("DELETE FROM cadastros WHERE id=:id");
        return $stnt->execute(['id'=>$id]);
    }
}

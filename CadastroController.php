<?php
class CadastroController {
    private $model;
    public function __construct() { $this->model = new Cadastro(); }
    public function index() {
        $cadastros = $this->model->listar();
        require __DIR__ . '/../views/cadastros/index.php';
    }
    // Recebe os campos uma única vez para cadastro e edição.
    private function dados() {
        $nome = trim((string) filter_input(INPUT_POST, 'nome'));
        $cnpj = trim((string) filter_input(INPUT_POST, 'cnpj'));
        $descricao = filter_input(INPUT_POST, 'descricao');
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $data_inicio = filter_input(INPUT_POST, 'data_inicio') ?: null;
        $data_evento = filter_input(INPUT_POST, 'data_evento') ?: null;
        $ativo = filter_input(INPUT_POST, 'ativo') === '1' ? 1 : 0;
        if ($nome === '' || ($cnpj !== '' && !preg_match('/^[0-9]{14}$/', $cnpj))) {
            throw new InvalidArgumentException('Confira nome e CNPJ.');
        }
        if (($quantidade === false && $_POST['quantidade'] !== '') || ($valor === false && $_POST['valor'] !== '')) {
            throw new InvalidArgumentException('Confira os números.');
        }
        $cnpj = $cnpj === '' ? null : $cnpj;
        $quantidade = $quantidade === false ? null : $quantidade;
        $valor = $valor === false ? null : $valor;
        return compact('nome','cnpj','descricao','quantidade','valor','data_inicio','data_evento','ativo');
    }
    public function adicionar() { $this->formulario(false); }
    public function editar() { $this->formulario(true); }
    private function formulario(bool $editar) {
        $id = $editar ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : null;
        $registro = $editar && $id ? $this->model->buscarPorId($id) : [];
        if ($editar && !$registro) { $this->voltar(); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $values = $this->dados();
                if ($editar) $this->model->atualizar($values, $id);
                else $this->model->salvar($values);
                $this->voltar();
            } catch (InvalidArgumentException $e) { $erro = $e->getMessage(); }
            catch (PDOException $e) { $erro = 'Não foi possível salvar. Confira os dados e CNPJ duplicado.'; }
            $registro = $_POST + $registro;
            $registro['ativo'] = isset($_POST['ativo']) ? 1 : 0;
        }
        require __DIR__ . '/../views/cadastros/formulario.php';
    }
    public function excluir() {
        // POST evita excluir por simples acesso a um link.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id) $this->model->excluir($id);
        }
        $this->voltar();
    }
    private function voltar() { header('Location: /lp3_projeto/cadastros'); exit; }
}

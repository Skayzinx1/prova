<?php include __DIR__ . '/../layout/header.php'; ?>
<?php // htmlspecialchars protege a saída HTML; o mesmo formulário serve para criar e editar.
function campo($registro, $nome) { return htmlspecialchars((string)($registro[$nome] ?? ''), ENT_QUOTES, 'UTF-8'); }
?>
<div class="page-layout">
<?php include __DIR__ . '/../layout/nav.php'; ?>
<div class="content-panel">
<h3><?= $editar ? 'Editar' : 'Cadastrar' ?></h3>
<?php if (isset($erro)): ?><p class="text-danger"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
<form method="POST" action="/lp3_projeto/cadastros/<?= $editar ? 'editar?id=' . $id : 'adicionar' ?>" class="card-form">
<?php // Cada tipo de input aparece uma vez. name = chave recebida no controller.
$campos = ['nome'=>['Nome','text','required maxlength="120"'], 'cnpj'=>['CNPJ','text','maxlength="14" pattern="[0-9]{14}"'], 'quantidade'=>['Quantidade','number','step="1"'], 'valor'=>['Valor','number','step="0.01"'], 'data_inicio'=>['Data','date',''], 'data_evento'=>['Data e hora','datetime-local','']];
foreach ($campos as $nome => [$label,$tipo,$atributos]): ?>
<div class="form-group"><label for="<?= $nome ?>"><?= $label ?></label>
<input class="form-control" id="<?= $nome ?>" name="<?= $nome ?>" type="<?= $tipo ?>" <?= $atributos ?> value="<?= $nome === 'data_evento' ? str_replace(' ', 'T', campo($registro,$nome)) : campo($registro,$nome) ?>"></div>
<?php endforeach; ?>
<div class="form-group"><label for="descricao">Descrição</label><textarea class="form-control" id="descricao" name="descricao"><?= campo($registro,'descricao') ?></textarea></div>
<div class="form-group"><label><input type="checkbox" name="ativo" value="1" <?= ($registro['ativo'] ?? 1) ? 'checked' : '' ?>> Ativo</label></div>
<button class="btn btn-success" type="submit">Salvar</button><a class="btn btn-secondary" href="/lp3_projeto/cadastros">Voltar</a>
</form></div></div>
<?php include __DIR__ . '/../layout/footer.php'; ?>

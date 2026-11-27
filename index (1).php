<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
<?php include __DIR__ . '/../layout/nav.php'; ?>
<div class="content-panel"><div class="header-action"><h3>Cadastros</h3><a class="btn btn-success btn-sm" href="/lp3_projeto/cadastros/adicionar">+ Novo</a></div>
<div style="overflow-x:auto"><table class="table table-striped">
<thead><tr><?php $colunas = ['id','nome','cnpj','descricao','quantidade','valor','data_inicio','data_evento','ativo']; foreach ($colunas as $coluna): ?><th><?= $coluna ?></th><?php endforeach; ?><th>Ações</th></tr></thead>
<tbody><?php foreach ($cadastros as $registro): ?><tr>
<?php // Exibe todos os campos sem repetir o mesmo td.
foreach ($colunas as $coluna): ?><td><?= htmlspecialchars((string)($coluna === 'ativo' ? ($registro[$coluna] ? 'Sim' : 'Não') : $registro[$coluna])) ?></td><?php endforeach; ?>
<td><a class="btn btn-warning btn-sm" href="/lp3_projeto/cadastros/editar?id=<?= (int)$registro['id'] ?>">Editar</a>
<form method="POST" action="/lp3_projeto/cadastros/excluir" onsubmit="return confirm('Excluir registro?')"><input type="hidden" name="id" value="<?= (int)$registro['id'] ?>"><button class="btn btn-danger btn-sm">Excluir</button></form></td></tr><?php endforeach; ?>
<?php if (!$cadastros): ?><tr><td colspan="10">Nenhum cadastro.</td></tr><?php endif; ?></tbody></table></div></div></div>
<?php include __DIR__ . '/../layout/footer.php'; ?>

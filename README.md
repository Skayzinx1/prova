# LP3 — modelo único de consulta MVC
Copie lp3_projeto para htdocs do XAMPP, ligue Apache e MySQL, importe schema.sql no phpMyAdmin e acesse http://localhost/lp3_projeto/. Abra a pasta no VS Code. Database.php mantém curso_db, root e senha vazia do original. Se necessário, altere para seu ambiente.

## Adaptação na prova
Troque cadastros pelo nome da tabela, Cadastro pelo nome da classe e ajuste campos no SQL, Model, Controller e Views. Atualize rotas e menu. O exemplo reúne tipos de dados, não cria as cinco tabelas da prova. ID é automático e não entra no INSERT. Campos opcionais podem receber NULL. Para NOT NULL use required e valide no Controller. BOOLEAN: checkbox ou select, 0/1. DEFAULT FALSE: altere o padrão do SQL e do formulário. CURRENT_TIMESTAMP: omita a coluna no INSERT para usar o padrão do banco. INT DEFAULT 0: omita no INSERT ou envie zero. CNPJ deve ser texto para preservar zeros iniciais. Use htmlspecialchars na saída.

## Campos por tabela (referência)
- eventos: titulo, descricao, local_evento, data_evento, capacidade, ativo.
- funcionarios: nome, cargo, salario, data_admissao, observacoes, ativo.
- fornecedores: razao_social, cnpj, telefone, email, endereco, ativo.
- cursos: nome, descricao, carga_horaria, valor, data_inicio, nivel.
- noticias: titulo, conteudo, autor, data_publicacao, visualizacoes, publicada.

Mantidos o layout, PDO, autoload, URLs e métodos do projeto original. Para evitar repetição, os dados de cadastro/edição e formulário são compartilhados; o array de parâmetros substitui a assinatura longa original. Exclusão usa POST em vez de GET. Material de estudo local, não destinado à produção (não inclui autenticação ou proteção CSRF). Bootstrap original usa CDN, então sem internet parte do estilo pode não carregar.

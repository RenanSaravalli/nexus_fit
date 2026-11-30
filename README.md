# NexusFit

Trabalho de Web II: gestão de treinos em PHP puro, MySQL e MVC simples, sem frameworks ou instalação de pacotes. Os nomes e as validações priorizam português e código didático.

## Executar

1. Baixe este repositório e abra a pasta que contém `index.php`.
2. Tenha PHP 8 ou superior com `pdo_mysql` e `mbstring`, além do MySQL em execução.
3. No phpMyAdmin, abra **Importar**, selecione **`banco/nexusfit.sql`** e clique em **Executar/Importar**. Esse é o único arquivo SQL necessário: cria o banco `nexusfit` e as sete tabelas completas.
4. Ajuste host, banco, usuário e senha em `config/conexao.php` com as credenciais do MySQL da máquina.
5. Na pasta do projeto, execute:

```bash
php -S localhost:8000
```

Abra `http://localhost:8000/teste_conexao.php` para conferir a conexão e depois `http://localhost:8000/index.php`. Mantenha o terminal aberto; `Ctrl+C` encerra o servidor. Se a porta estiver ocupada, use `8001` e altere a URL. No XAMPP, também é possível colocar a pasta em `htdocs`, iniciar Apache e banco e acessar `http://localhost/nexus_fit/`.

### Sobre o arquivo SQL

Use `banco/nexusfit.sql` para instalar em um banco novo. Não é necessário executar arquivos de atualização separados nem criar tabelas manualmente. O usuário do MySQL precisa ter permissão para criar o banco e as tabelas.

O script não contém comandos de exclusão nem contas de teste. Se for importado novamente em um banco compatível, mantém as tabelas e os dados existentes. Ele **não modifica a estrutura de tabelas antigas**: `CREATE TABLE IF NOT EXISTS` apenas cria as que não existem. Uma base de uma versão antiga com colunas ausentes precisa ser migrada antes de ser usada; não apague dados para reinstalar sem fazer backup.

Após importar, cadastre uma conta de professor e outra de aluno pela tela de cadastro do aplicativo.

## Cadastro e autorização

O próprio usuário escolhe **Aluno** ou **Professor** no cadastro. O login usa CPF e senha. Não há administrador nem aprovação de novos cadastros. Contas antigas com tipo `pendente` precisam ter o tipo ajustado para `aluno` ou `professor` no phpMyAdmin; os dados antigos não são convertidos automaticamente.

Seguindo o exemplo de autorização da aula, `autorizacao.php` contém `exigirLogin()`, `exigirPerfil()` e `verificarInatividade()`. O servidor confere a permissão antes de chamar as operações do Model. A sessão guarda identificação e perfil, nunca a senha, e expira após 15 minutos sem requisições. Um novo login não apaga o progresso do treino. O menu mostra apenas as opções do perfil, mas o bloqueio também funciona por URL direta.

Senhas usam `password_hash()` e `password_verify()`. Formulários de alteração usam POST e um token de sessão. CPF é validado por 11 números, não pelos dígitos verificadores. O cadastro valida e-mail, perfil, senha mínima de seis caracteres e confirmação. E-mail e CPF não podem repetir.

## Professor

1. Perfil: nome, quantidade de treinos e quantidade de alunos distintos vinculados aos seus treinos.
2. **Controlar treinos:** criar, editar, excluir e acessar o vínculo de alunos.
3. **Cadastrar/editar treino:** nome, objetivo, grupo muscular, ênfase e dificuldade. Data de criação automática.
4. **Gerenciar exercícios:** selecionar exercícios do catálogo, ajustar séries/repetições ou cadastrar um novo exercício e voltar à seleção. Desmarcar um exercício remove-o do treino ao salvar.
5. **Vincular aluno:** selecionar um aluno para o treino atual. O mesmo aluno não é vinculado duas vezes.

Cada professor gerencia somente seus próprios treinos e seu catálogo. Excluir retira o treino das listas, preservando o histórico e eventuais execuções já iniciadas. Internamente isso é feito com a coluna `excluido`.

## Aluno

1. Perfil → **Meus treinos**: mostra somente os treinos vinculados pelo professor.
2. **Visualizar:** dados e exercícios do treino; botões Iniciar e Voltar.
3. **Em andamento:** cronômetro e caixas para marcar exercícios. Cada marcação salva no banco. Atualizar a página mantém o tempo e as marcações.
4. **Concluir treino:** finaliza a execução e registra o horário de término, mesmo que nem todos os exercícios estejam marcados. As marcações são preservadas.
5. **Histórico:** nome, data, situação e duração; permite continuar uma execução em andamento.

Só pode existir uma execução ativa por aluno. Clicar em Iniciar novamente leva à execução já aberta. O cronômetro usa a data inicial salva no banco. A execução copia os exercícios, portanto edições posteriores do professor não alteram um treino que o aluno já iniciou.

## Organização

- `index.php`: inicia sessão, verifica inatividade e escolhe a ação com `switch`.
- `app/controllers/`: autenticação, autorização e fluxos de professor e aluno.
- `app/models/`: consultas PDO e operações no banco (Usuario, Treino, Exercicio e Historico).
- `app/views/`: formulários e páginas de cada perfil, com cabeçalho/rodapé reutilizados.
- `public/css/estilo.css`: layout simples em coluna, adaptado ao celular.
- `public/js/cronometro.js`: atualização visual do tempo.
- `banco/nexusfit.sql`: arquivo único com toda a estrutura do banco.

Tabelas: `usuarios`, `treinos`, `catalogo_exercicios`, `exercicios` (itens do treino), `aluno_treino`, `historico_treinos` e `historico_exercicios` (itens de cada execução).

## Roteiro de apresentação

1. Cadastre duas contas fictícias, uma de cada perfil, com CPFs/e-mails diferentes.
2. Entre como professor e crie um treino.
3. Cadastre dois exercícios, selecione-os e salve.
4. Vincule a conta do aluno e confira os números no perfil do professor.
5. Saia pelo menu e entre como aluno.
6. Visualize o treino, inicie, marque exercícios e atualize a página para mostrar a persistência.
7. Clique em Concluir treino e confira o histórico.
8. Como professor, edite ou exclua o treino; o histórico anterior do aluno permanece.

## Problemas comuns

- `could not find driver`: habilite `pdo_mysql` no PHP.
- `Access denied`: confira as credenciais do MySQL.
- Banco ou tabela inexistente: confira se importou `banco/nexusfit.sql` completo e se a conexão aponta para `nexusfit`.
- Coluna inexistente em banco antigo: a importação não altera tabelas já existentes; confira a seção sobre o arquivo SQL.
- Acesso negado: entre com o perfil correspondente à tela.
- Cadastro antigo pendente: ajuste apenas esse registro para um dos dois perfis no banco.

Ao trabalhar em dupla, atualizem o código antes de editar e revisem a conexão antes de enviar alterações ao GitHub. Não é necessário recriar o banco a cada mudança no PHP.

## Guia para apresentação

Consulte [o guia do código](docs/GUIA_APRESENTACAO.md) para entender cada arquivo, os módulos de professor e aluno e as funções essenciais do sistema.

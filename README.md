# NexusFit

Projeto da disciplina de **Web II**, desenvolvido em dupla para praticar PHP puro, MySQL, formulários, sessões, orientação a objetos básica e MVC simples.

A proposta é criar um aplicativo de treinos com dois perfis principais: o **professor** cadastra e organiza os treinos; o **aluno** consulta e realiza os treinos recebidos.

## O que está funcionando hoje

- Cadastro público de usuários, inicialmente com o tipo `pendente`.
- Login com CPF e senha, bloqueando cadastros pendentes.
- Página inicial após o login, mostrando o nome e o tipo do usuário.
- Sessão de usuário e saída do sistema (logout).
- Cadastro, listagem, edição e exclusão de usuários (CRUD).
- Alteração do tipo de usuário pelo formulário de edição.
- Senhas armazenadas como hash com `password_hash()` e verificadas com `password_verify()`.
- Acesso ao banco com PDO e consultas preparadas (prepared statements).

**Ainda em desenvolvimento:** o perfil administrador e as permissões de acesso. Atualmente, o gerenciamento de usuários pode ser acessado diretamente pela URL, mesmo sem login. Apenas a ação `home` verifica a existência de uma sessão. Esta versão é destinada aos testes locais da disciplina.

O script SQL já cria as tabelas de treinos, exercícios, vínculos com alunos e histórico, mas as funcionalidades e telas desses módulos ainda não foram implementadas. Professor e aluno acessam a mesma página inicial simples.

## Como executar no computador da faculdade

### 1. Preparar o ambiente

É necessário ter:

- PHP com as extensões `PDO` e `pdo_mysql` habilitadas.
- MySQL em execução e uma conta com permissão para criar o banco e as tabelas.
- Um navegador.
- Git, caso prefira clonar o repositório em vez de baixar o ZIP.

O projeto não utiliza frameworks e não precisa de Composer, Node.js ou instalação de pacotes.

No terminal, é possível conferir o PHP e suas extensões com:

```bash
php -v
php -m
```

Na lista de extensões, procure `PDO` e `pdo_mysql`.

### 2. Baixar o projeto

```bash
git clone https://github.com/RenanSaravalli/nexus_fit.git
cd nexus_fit
```

Também é possível usar **Code → Download ZIP** no GitHub, extrair os arquivos e abrir um terminal dentro da pasta que contém o `index.php`.

### 3. Criar o banco de dados

Importe o arquivo [banco/nexusfit.sql](banco/nexusfit.sql) completo. Ele cria o banco `nexusfit`, seleciona esse banco e cria as tabelas. O último comando adiciona o tipo `pendente`, necessário para o cadastro público.

**Pelo phpMyAdmin:**

1. Inicie o serviço de banco de dados e o Apache, caso utilize o phpMyAdmin pelo XAMPP.
2. Abra o phpMyAdmin, normalmente em `http://localhost/phpmyadmin`.
3. Na página inicial, abra a aba **Importar**.
4. Selecione `banco/nexusfit.sql` e execute a importação.
5. Confirme que o banco `nexusfit` aparece com as cinco tabelas.

**Ou pelo terminal do MySQL:**

Na pasta do projeto, execute o comando abaixo, substituindo `seu_usuario` pelo usuário do banco:

```bash
mysql -u seu_usuario -p
```

Digite a senha quando solicitada e, dentro do MySQL, execute:

```sql
SOURCE banco/nexusfit.sql;
SHOW TABLES;
EXIT;
```

O script é para a instalação inicial: os comandos `CREATE TABLE` não ignoram tabelas existentes. Se o banco já estiver configurado, não importe novamente sobre ele. O arquivo também não cria contas de acesso ao MySQL nem usuários de demonstração do aplicativo.

### 4. Configurar a conexão

Abra [config/conexao.php](config/conexao.php) e ajuste as variáveis dentro de `conectarBanco()` conforme o computador da faculdade:

```php
$host = "localhost";
$banco = "nexusfit";
$usuario = "seu_usuario_do_mysql";
$senha = "sua_senha_do_mysql";
```

Esses valores são as credenciais **do MySQL**, não o CPF e a senha usados na tela de login do NexusFit. Os valores que já estão no arquivo pertencem ao ambiente de desenvolvimento e podem não funcionar em outro computador.

Em uma instalação local de XAMPP sem alteração das credenciais, o usuário pode ser `root` e a senha vazia (`""`). Confirme a configuração da máquina antes de usar esses valores.

Se o MySQL usar uma porta diferente da padrão, informe-a na string de conexão do PDO, por exemplo: `mysql:host=$host;port=3307;dbname=$banco;charset=utf8mb4`.

### 5. Iniciar o projeto

No terminal, dentro da pasta que contém `index.php`, execute:

```bash
php -S localhost:8000
```

Mantenha esse terminal aberto durante o teste. O MySQL também precisa continuar em execução.

Primeiro, abra [o teste de conexão](http://localhost:8000/teste_conexao.php). O resultado esperado é:

```text
Conexão realizada com sucesso!
```

Depois, abra [o NexusFit](http://localhost:8000/index.php). A primeira tela é o login. Para encerrar o servidor PHP, pressione `Ctrl+C` no terminal.

**Alternativa com Apache/XAMPP:** coloque a pasta `nexus_fit` dentro de `htdocs`, inicie Apache e o banco e acesse `http://localhost/nexus_fit/index.php`. Nesse caso, não é necessário executar `php -S`; substitua a base `http://localhost:8000/` dos exemplos por `http://localhost/nexus_fit/`.

## Roteiro para testar e apresentar à professora

Não existe uma conta pronta no banco. Crie os usuários pelos formulários para que a senha seja salva corretamente como hash.

### Cadastro público, aprovação e login

1. Abra `http://localhost:8000/index.php` e clique em **Cadastre-se**.
2. Preencha o formulário com dados fictícios de teste, por exemplo:

   | Campo | Exemplo |
   | --- | --- |
   | Nome | Aluno Teste |
   | E-mail | aluno.teste@example.com |
   | CPF | 11122233344 |
   | Telefone | 11999999999 |
   | Senha | teste123 |

3. Após cadastrar, tente entrar com esse CPF e senha. A mensagem esperada é **“Seu cadastro ainda está aguardando aprovação.”**
4. Abra diretamente `http://localhost:8000/index.php?acao=listarUsuarios`.
5. Clique em **Editar** no usuário criado, mude o tipo de **Pendente** para **Aluno** e salve. Deixe **Nova senha** vazia para manter a senha atual.
6. Volte à tela de login e entre novamente. A página inicial deve mostrar o nome e o tipo do usuário.
7. Clique em **Sair**. Ao tentar acessar `index.php?acao=home` sem login, o sistema deve voltar à tela de login.

Essa aprovação pela URL direta é o procedimento de teste da versão atual. Futuramente, o gerenciamento deverá ficar restrito ao administrador.

### Gerenciamento de usuários

1. Na listagem de usuários, clique em **Cadastrar novo usuário**.
2. Cadastre um segundo usuário, com outro CPF e outro e-mail, selecionando **Professor**.
3. Teste o login desse professor: o cadastro pelo gerenciamento já recebe o tipo selecionado e não passa pela etapa de pendência.
4. Na listagem, edite nome ou telefone e confirme que a alteração foi salva.
5. Se quiser testar troca de senha, preencha **Nova senha**, salve e faça um novo login com ela.
6. Crie um usuário descartável e use **Excluir** para demonstrar a remoção. O botão envia a exclusão imediatamente, sem uma tela de confirmação.

Também vale demonstrar a mensagem de senha incorreta e a tentativa de cadastrar CPF ou e-mail repetido. Atualmente, o CPF é verificado pela quantidade de 11 números; não há validação dos dígitos verificadores. A senha de cadastro deve ter pelo menos 6 caracteres, e o telefone é opcional.

## Como o código está organizado

```text
nexus_fit/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php       # Cadastro público, login e logout
│   │   └── UsuarioController.php    # Operações do gerenciamento de usuários
│   ├── models/
│   │   └── Usuario.php              # Consultas e alterações na tabela usuarios
│   └── views/
│       ├── auth/
│       │   ├── cadastro.php         # Formulário público de cadastro
│       │   └── login.php            # Formulário de login
│       └── usuarios/
│           ├── cadastrar.php       # Cadastro pelo gerenciamento
│           ├── editar.php          # Edição e alteração do tipo
│           └── listar.php          # Tabela de usuários e ações
├── banco/
│   └── nexusfit.sql                 # Criação do banco e das tabelas
├── config/
│   └── conexao.php                  # Conexão PDO com MySQL
├── index.php                       # Início da sessão e escolha das ações
├── teste_conexao.php                # Verificação isolada da conexão
└── README.md
```

O projeto usa **MVC simples**:

- **Model:** conversa com o banco de dados. Exemplo: `Usuario.php` busca, cadastra, atualiza e exclui usuários.
- **View:** apresenta o HTML, os formulários e os dados na tela.
- **Controller:** recebe os dados da requisição, faz as validações, chama o Model e escolhe a View ou o redirecionamento.

O `index.php` lê `$_GET['acao']` e utiliza um `switch` para chamar o método correspondente. Por exemplo, o formulário de login envia CPF e senha por POST para `index.php?acao=autenticar`. O `AuthController` busca o usuário pelo CPF, verifica a senha e o tipo e, quando autorizado, salva `id`, `nome`, `cpf` e `tipo` em `$_SESSION['usuario']` antes de redirecionar para `home`.

### Principais ações

Todas as ações abaixo são acessadas por `index.php?acao=NOME_DA_ACAO`.

| Ação | Uso |
| --- | --- |
| `login` | Exibir o login (ação inicial padrão) |
| `cadastro` | Exibir o cadastro público |
| `realizarCadastro` | Receber o cadastro público por POST |
| `autenticar` | Receber CPF e senha por POST |
| `home` | Exibir a página inicial do usuário autenticado |
| `logout` | Encerrar a sessão |
| `listarUsuarios` | Exibir o gerenciamento de usuários |
| `formCadastrarUsuario` | Exibir o cadastro pelo gerenciamento |
| `cadastrarUsuario` | Receber o novo usuário por POST |
| `formEditarUsuario` | Exibir a edição; recebe também `&id=ID_DO_USUARIO` |
| `editarUsuario` | Receber as alterações por POST |
| `excluirUsuario` | Receber o ID e excluir por POST |

Use os formulários para enviar as ações POST; abrir apenas a URL no navegador não envia os dados necessários.

### Tabelas do banco

| Tabela | Finalidade |
| --- | --- |
| `usuarios` | Dados de acesso e tipo: `pendente`, `professor` ou `aluno` |
| `treinos` | Dados do treino e referência ao professor |
| `exercicios` | Exercícios, séries e repetições de cada treino |
| `aluno_treino` | Vínculo entre aluno e treino |
| `historico_treinos` | Início, fim e situação de uma execução de treino |

A tabela `usuarios` possui `id`, `nome`, `email`, `cpf`, `senha`, `telefone`, `tipo` e `data_cadastro`. CPF e e-mail são únicos. No momento, somente essa tabela é utilizada pelas telas e pelos controllers.

## Problemas comuns na configuração

| Problema | O que conferir |
| --- | --- |
| `php` não é reconhecido no terminal | Verifique se o PHP está instalado e no PATH. No Windows com XAMPP, é possível usar `C:\xampp\php\php.exe -S localhost:8000` dentro da pasta do projeto. |
| `could not find driver` | Habilite `pdo_mysql` no PHP utilizado pelo servidor e reinicie o servidor PHP. |
| `Access denied for user` | Confira usuário, senha e permissões do MySQL em `config/conexao.php`. |
| `Unknown database 'nexusfit'` | Importe o arquivo SQL e confira o nome do banco na conexão. |
| `Connection refused` ou falha ao localizar o servidor MySQL | Confira se o banco está iniciado e se host e porta estão corretos. |
| `Table ... already exists` ao importar | O banco já possui tabelas. Não repita a instalação inicial sobre uma base existente. |
| Erro envolvendo o tipo `pendente` | Confira se o último `ALTER TABLE` do arquivo SQL foi executado. |
| Porta 8000 ocupada | Use `php -S localhost:8001` e altere a porta dos endereços no navegador. |
| Página não encontrada | Execute o servidor na pasta que contém `index.php` e confira o endereço utilizado. |
| Cadastro aguardando aprovação | Edite o usuário no gerenciamento e altere o tipo para aluno ou professor. |

## Próximas etapas e combinados da dupla

As próximas etapas são implementar o administrador e as permissões, o gerenciamento de treinos e exercícios pelo professor, o vínculo de treinos com alunos e a execução e o histórico dos treinos pelo aluno.

Durante o desenvolvimento, manter:

- PHP puro, sem frameworks, com lógica simples e fácil de explicar em aula.
- Nomes de variáveis, funções e métodos preferencialmente em português brasileiro.
- A estrutura MVC atual, reaproveitando os arquivos e padrões existentes.
- PDO e prepared statements para operações com o banco.
- POST nos formulários que cadastram, alteram ou excluem dados.
- `password_hash()` e `password_verify()` para trabalhar com senhas.
- HTML simples enquanto o foco for validar o funcionamento.

Antes de começar a trabalhar, atualize o código com `git pull` se a cópia local não tiver alterações pendentes. Revise as mudanças antes de enviar ao GitHub, especialmente as credenciais locais de `config/conexao.php`. Ao mudar o banco ou adicionar uma funcionalidade, atualize também o SQL e este README para que os dois consigam reproduzir o ambiente.

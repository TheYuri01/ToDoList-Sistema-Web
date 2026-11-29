# Wheneri (To Do List)

O **Wheneri** é um sistema web de gerenciamento de tarefas e projetos. A ideia central é simples: você cria quadros, coloca blocos dentro deles e adiciona suas tarefas nesses blocos. É uma mistura de um quadro Kanban (estilo Trello) com uma To-Do List simples e rápida. 

Além da organização básica, o projeto conta com um "Assistente" (uma demonstração de IA) que pega um texto corrido que você digita e transforma em tarefas organizadas por prioridade, além de permitir personalizar as cores do sistema e o tema (claro/escuro).

## 🛠 O que tem no sistema

- **Autenticação:** Cadastro e login de usuários com senhas criptografadas (`password_hash`).
- **Quadros e Blocos:** Você cria um quadro (ex: "Faculdade") e dentro dele cria blocos/colunas (ex: "A Fazer", "Em Andamento", "Concluído").
- **Tarefas:** Criação rápida de tarefas, podendo definir prioridade (Alta, Média ou Baixa), descrição e anexar arquivos (imagens ou PDFs).
- **Assistente IA (Demonstração):** Na tela inicial e dentro dos blocos, tem um chat onde você digita o que precisa fazer e o sistema quebra o texto em tarefas separadas.
- **Filtros e Busca:** Busca por texto e filtros por prioridade.
- **Tema e Cores:** Alternância entre modo claro e escuro, além de opções de cores de destaque.
- **Segurança:** Permissões de acesso (um usuário não vê as tarefas de outro), proteção contra SQL Injection e restrição de arquivos no upload.

## 💻 Tecnologias usadas

- **PHP** (com PDO para conexão com o banco)
- **MySQL** (Banco de dados relacional)
- **Bootstrap 5** e **Bootstrap Icons** (Interface)
- **HTML, CSS e JavaScript** puros para as interações (modais, temas, etc.)

## 🚀 Como rodar o projeto

Como o projeto foi feito em PHP puro, a forma mais fácil de rodar é usando o **XAMPP**.

1. **Clone ou baixe o projeto** e coloque a pasta dentro do diretório do seu servidor local (`htdocs` no XAMPP ou `www` no Laragon).
2. **Inicie o Apache e o MySQL** no painel do XAMPP.
3. **Configure o banco de dados:**
   - Abra o `phpMyAdmin` (`http://localhost/phpmyadmin`).
   - Crie um banco de dados chamado `wheneri`.
   - Vá na aba **Importar** e selecione o arquivo `banco.txt` (que está na raiz do projeto) para criar as tabelas.
4. **Configuração de acesso:**
   - Abra o arquivo `config.php` na raiz.
   - Verifique se o usuário (`root`) e a senha (`''` ou vazia) do banco estão de acordo com o seu ambiente.
5. **Acesse no navegador:**
   - Vá para `http://localhost/wheneri`.

## 🔑 Credenciais de teste

Se você importou o banco e quiser testar direto, pode usar as contas abaixo (ou criar uma nova pelo botão de Cadastro):

- **Admin:**
  - E-mail: `admin@wheneri.com`
  - Senha: `admin123`
- **Usuário comum:**
  - E-mail: `convidado@wheneri.com`
  - Senha: `convidado123`

## 📁 Estrutura de pastas

```text
wheneri/
├── assets/          # CSS e estilos (app.css)
├── includes/        # Header, footer e funções de autenticação
├── lib/             # Funções auxiliares (validação de e-mail, etc.)
├── uploads/         # Pasta onde ficam os arquivos anexados nas tarefas
├── banco.txt        # Script SQL para criar as tabelas no banco
├── config.php       # Conexão com o banco e configurações globais
├── index.php        # Tela inicial (lista de tarefas + assistente IA)
├── quadro.php       # Tela principal do Kanban (colunas e cards)
├── tarefa_salvar.php # Processa a criação de tarefas
└── ...              # Demais arquivos de CRUD e controle
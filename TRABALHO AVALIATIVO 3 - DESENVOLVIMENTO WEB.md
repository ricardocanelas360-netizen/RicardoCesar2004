# TRABALHO AVALIATIVO 3 - DESENVOLVIMENTO WEB

## Projeto: Sistema de Cadastro de Clientes (CRUD Completo)

Este projeto foi desenvolvido para atender aos requisitos do Trabalho Avaliativo 3 de Desenvolvimento Web, demonstrando o domínio das tecnologias **HTML5**, **CSS3**, **JavaScript**, **PHP** e **MySQL** para a criação de um sistema dinâmico com operações CRUD (Create, Read, Update, Delete).

---

## 1. Requisitos Técnicos Obrigatórios Atendidos

| Requisito | Status | Implementação |
| :--- | :--- | :--- |
| **HTML5** (Estrutura Semântica) | ✅ Atendido | Uso de tags semânticas como `<header>`, `<main>`, `<footer>` e `<nav>` em todas as páginas (`index.php`, `admin.php`, `editar.php`). |
| **CSS3** (Layout Responsivo e Estilização) | ✅ Atendido | Arquivo `css/style.css` com estilização personalizada, uso de variáveis CSS e layout responsivo (`@media queries`) para adaptação em diferentes tamanhos de tela. |
| **JavaScript** (Validação de Formulários) | ✅ Atendido | Arquivo `js/script.js` implementa validação de campos (`nome`, `email`, `telefone`) no lado do cliente antes do envio, garantindo a integridade dos dados. |
| **JavaScript** (Interação Visual) | ✅ Atendido | `js/script.js` inclui um script para exibir mensagens de sucesso/erro dinamicamente, com efeito de *fade out* após 5 segundos. |
| **PHP** (Processamento de Requisições) | ✅ Atendido | Arquivo `processa_crud.php` gerencia todas as operações de **C**reate, **U**pdate e **D**elete, utilizando *Prepared Statements* para segurança. |
| **PHP** (Separação de Lógica) | ✅ Atendido | A lógica de servidor está separada da interface: `processa_crud.php` (lógica CRUD) e `funcoes_crud.php` (funções de leitura) lidam com o backend, enquanto `index.php`, `admin.php` e `editar.php` cuidam do frontend. |
| **MySQL** (Conexão via `conexao.php`) | ✅ Atendido | Arquivo `conexao.php` configura a conexão com o banco de dados MySQL usando a extensão `mysqli`. |
| **MySQL** (1 Tabela Principal e 1 Auxiliar) | ✅ Atendido | **Tabela Principal:** `clientes`. **Tabela Auxiliar (Relacionada):** `status_cliente`, ligada por Chave Estrangeira (`id_status`). |
| **Interface de Gerenciamento** | ✅ Atendido | Página `admin.php` permite **Visualizar** (Read), e oferece links para **Editar** (Update) e **Excluir** (Delete) registros. |

---

## 2. Estrutura do Projeto

O projeto segue a seguinte organização de arquivos:

```
/projeto_crud_clientes
├── index.php           <- Página de Cadastro (Create)
├── admin.php           <- Painel Administrativo / Listagem (Read, Delete)
├── editar.php          <- Página de Edição (Update)
├── processa_crud.php   <- Lógica de Servidor (C, U, D)
├── funcoes_crud.php    <- Funções de Leitura (R)
├── conexao.php         <- Configuração de Conexão com o Banco de Dados
├── /css
│   └── style.css       <- Estilização e Responsividade
├── /js
│   └── script.js       <- Validação de Formulários e Interatividade
└── /db
    └── estrutura_db.sql  <- Script SQL para criação das tabelas
```

---

## 3. Configuração do Banco de Dados

Para configurar o banco de dados, siga os passos:

1.  **Crie o Banco de Dados:** No seu gerenciador MySQL (ex: phpMyAdmin), crie um banco de dados chamado `crud_clientes`.
2.  **Execute o Script SQL:** Importe e execute o conteúdo do arquivo `db/estrutura_db.sql` no banco de dados `crud_clientes`.
3.  **Ajuste a Conexão:** Edite o arquivo `conexao.php` e ajuste as variáveis `$host`, `$usuario`, `$senha` e `$banco` conforme a sua configuração local.

### Estrutura das Tabelas:

| Tabela | Função | Chave Estrangeira |
| :--- | :--- | :--- |
| **clientes** | Armazena os dados principais dos clientes (Nome, E-mail, Telefone). | `id_status` (FK para `status_cliente`) |
| **status_cliente** | Armazena os possíveis status de um cliente (Ativo, Inativo, Pendente). | N/A |

---

## 4. Funcionalidades Detalhadas

| Página/Arquivo | Funcionalidades | Operação CRUD |
| :--- | :--- | :--- |
| `index.php` | Exibe o formulário para inclusão de novos clientes. | **CREATE** |
| `admin.php` | Exibe a lista completa de clientes, incluindo o status. | **READ** |
| `editar.php` | Permite a alteração dos dados de um cliente existente. | **UPDATE** |
| `admin.php` (link) | Permite a exclusão de um cliente (com confirmação JavaScript). | **DELETE** |
| `processa_crud.php` | Recebe e processa todos os dados dos formulários. | C, U, D |
| `js/script.js` | Valida campos obrigatórios (Nome, E-mail) e exibe mensagens dinâmicas. | Interatividade |

---

## 5. Como Executar o Projeto

1.  Certifique-se de que seu servidor web (Apache) e servidor de banco de dados (MySQL) estejam ativos (ex: usando XAMPP/WAMP).
2.  Coloque a pasta `projeto_crud_clientes` no diretório raiz do seu servidor web (ex: `htdocs` no XAMPP).
3.  Acesse o projeto no seu navegador: `http://localhost/projeto_crud_clientes/index.php`
4.  Navegue entre as páginas e teste as operações de Cadastro, Listagem, Edição e Exclusão.

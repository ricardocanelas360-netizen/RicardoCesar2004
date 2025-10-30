<?php

/**
 * Arquivo de Conexão com o Banco de Dados MySQL
 *
 * ATENÇÃO: Altere as credenciais abaixo conforme sua configuração local.
 *
 * Requisitos:
 * - Servidor de Banco de Dados MySQL (ex: XAMPP, WAMP, MAMP)
 * - Nome do banco de dados: crud_clientes (ou o que você usar)
 */

$host = "localhost"; // Geralmente é 'localhost'
$usuario = "root";   // Usuário padrão do XAMPP/WAMP (altere se necessário)
$senha = "";         // Senha padrão do XAMPP/WAMP (altere se necessário)
$banco = "crud_clientes"; // Nome do banco de dados

// Tenta estabelecer a conexão
$conexao = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conexao->connect_error) {
    // Se a conexão falhar, exibe uma mensagem de erro e interrompe o script
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

// Opcional: Define o charset para evitar problemas com acentuação
$conexao->set_charset("utf8");

// A variável $conexao agora contém o objeto de conexão que será usado nas outras páginas PHP.
// Lembre-se de fechar a conexão ao final das operações com $conexao->close();

?>

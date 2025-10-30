<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'conexao.php';

// Verifica se a variável 'acao' foi passada via POST ou GET
$acao = isset($_REQUEST['acao']) ? $_REQUEST['acao'] : '';

// ------------------------------------------------------------------
// Função para Sanitizar e Validar dados (simples)
// ------------------------------------------------------------------
function sanitizar($conexao, $dado) {
    // Remove tags HTML e PHP
    $dado = strip_tags($dado);
    // Remove barras invertidas
    $dado = stripslashes($dado);
    // Escapa caracteres especiais para uso em consultas SQL
    $dado = $conexao->real_escape_string($dado);
    return $dado;
}

// ------------------------------------------------------------------
// CREATE (Cadastrar Novo Cliente)
// ------------------------------------------------------------------
if ($acao === 'cadastrar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitiza e obtém os dados do formulário
    $nome = sanitizar($conexao, $_POST['nome']);
    $email = sanitizar($conexao, $_POST['email']);
    $telefone = sanitizar($conexao, $_POST['telefone']);
    $id_status = 1; // Define como 'Ativo' por padrão (ID 1 na tabela status_cliente)

    // 2. Prepara a consulta SQL com Prepared Statements
    $sql = "INSERT INTO clientes (nome, email, telefone, id_status) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        // 3. Associa os parâmetros e executa
        $stmt->bind_param("sssi", $nome, $email, $telefone, $id_status);
        
        if ($stmt->execute()) {
            // Sucesso: Redireciona para a página administrativa com mensagem
            header("Location: admin.php?msg=Cliente cadastrado com sucesso!");
            exit();
        } else {
            // Erro na execução (ex: e-mail duplicado)
            $erro = "Erro ao cadastrar cliente: " . $stmt->error;
            header("Location: index.php?erro=" . urlencode($erro));
            exit();
        }
        $stmt->close();
    } else {
        // Erro na preparação da consulta
        $erro = "Erro na preparação do SQL: " . $conexao->error;
        header("Location: index.php?erro=" . urlencode($erro));
        exit();
    }
}

// ------------------------------------------------------------------
// UPDATE (Atualizar Cliente Existente)
// ------------------------------------------------------------------
if ($acao === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitiza e obtém os dados do formulário
    $id = sanitizar($conexao, $_POST['id']);
    $nome = sanitizar($conexao, $_POST['nome']);
    $email = sanitizar($conexao, $_POST['email']);
    $telefone = sanitizar($conexao, $_POST['telefone']);
    $id_status = sanitizar($conexao, $_POST['id_status']);

    // 2. Prepara a consulta SQL com Prepared Statements
    $sql = "UPDATE clientes SET nome = ?, email = ?, telefone = ?, id_status = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        // 3. Associa os parâmetros e executa
        $stmt->bind_param("sssi", $nome, $email, $telefone, $id_status, $id);
        
        if ($stmt->execute()) {
            // Sucesso
            header("Location: admin.php?msg=Cliente ID {$id} atualizado com sucesso!");
            exit();
        } else {
            // Erro na execução
            $erro = "Erro ao atualizar cliente: " . $stmt->error;
            header("Location: editar.php?id={$id}&erro=" . urlencode($erro));
            exit();
        }
        $stmt->close();
    } else {
        // Erro na preparação da consulta
        $erro = "Erro na preparação do SQL: " . $conexao->error;
        header("Location: editar.php?id={$id}&erro=" . urlencode($erro));
        exit();
    }
}

// ------------------------------------------------------------------
// DELETE (Excluir Cliente)
// ------------------------------------------------------------------
if ($acao === 'excluir' && isset($_GET['id'])) {
    // 1. Sanitiza e obtém o ID
    $id = sanitizar($conexao, $_GET['id']);

    // 2. Prepara a consulta SQL com Prepared Statements
    $sql = "DELETE FROM clientes WHERE id = ?";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        // 3. Associa o parâmetro e executa
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            // Sucesso
            header("Location: admin.php?msg=Cliente ID {$id} excluído com sucesso!");
            exit();
        } else {
            // Erro na execução
            $erro = "Erro ao excluir cliente: " . $stmt->error;
            header("Location: admin.php?erro=" . urlencode($erro));
            exit();
        }
        $stmt->close();
    } else {
        // Erro na preparação da consulta
        $erro = "Erro na preparação do SQL: " . $conexao->error;
        header("Location: admin.php?erro=" . urlencode($erro));
        exit();
    }
}

// ------------------------------------------------------------------
// Se nenhuma ação válida for encontrada, redireciona para a página inicial
// ------------------------------------------------------------------
if ($acao === '') {
    header("Location: index.php");
    exit();
}

// Fecha a conexão com o banco de dados
$conexao->close();

?>

<?php
// Inclui o arquivo de conexão
require_once 'conexao.php';

/**
 * Função para listar todos os clientes com seus respectivos status.
 * @param mysqli $conexao Objeto de conexão com o banco de dados.
 * @return array Um array de objetos com os dados dos clientes.
 */
function listarClientes($conexao) {
    // Consulta SQL que usa JOIN para buscar o nome do status
    $sql = "SELECT 
                c.id, 
                c.nome, 
                c.email, 
                c.telefone, 
                s.descricao AS status,
                c.data_cadastro
            FROM 
                clientes c
            JOIN 
                status_cliente s ON c.id_status = s.id
            ORDER BY 
                c.nome ASC";

    $resultado = $conexao->query($sql);
    $clientes = [];

    if ($resultado && $resultado->num_rows > 0) {
        while ($cliente = $resultado->fetch_object()) {
            $clientes[] = $cliente;
        }
    }

    return $clientes;
}

/**
 * Função para buscar um único cliente pelo ID.
 * @param mysqli $conexao Objeto de conexão com o banco de dados.
 * @param int $id O ID do cliente a ser buscado.
 * @return object|null O objeto cliente ou null se não encontrado.
 */
function buscarClientePorId($conexao, $id) {
    // Prepara a consulta usando Prepared Statements para segurança
    $sql = "SELECT id, nome, email, telefone, id_status FROM clientes WHERE id = ?";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows === 1) {
            return $resultado->fetch_object();
        }
        $stmt->close();
    }
    return null;
}

/**
 * Função para listar todos os status de cliente (usado no formulário de edição).
 * @param mysqli $conexao Objeto de conexão com o banco de dados.
 * @return array Um array de objetos com os dados dos status.
 */
function listarStatus($conexao) {
    $sql = "SELECT id, descricao FROM status_cliente ORDER BY id ASC";
    $resultado = $conexao->query($sql);
    $status = [];

    if ($resultado && $resultado->num_rows > 0) {
        while ($s = $resultado->fetch_object()) {
            $status[] = $s;
        }
    }

    return $status;
}

// Não fechar a conexão aqui, pois ela será usada pelas páginas que incluírem este arquivo.
// A conexão será fechada no processa_crud.php ou nas páginas que a utilizarem.

?>

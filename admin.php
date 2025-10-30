<?php
// Inclui o arquivo de funções CRUD e a conexão
require_once 'funcoes_crud.php';

// Obtém a lista de clientes
$clientes = listarClientes($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - CRUD Clientes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <ul>
                    <li><a href="index.php">Cadastrar Novo Cliente</a></li>
                    <li><a href="admin.php">Painel Administrativo</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>Painel Administrativo - Clientes Cadastrados</h1>

        <?php
        // Exibe mensagem de sucesso ou erro, se houver
        if (isset($_GET['msg'])) {
            echo '<div class="mensagem sucesso">' . htmlspecialchars($_GET['msg']) . '</div>';
        }
        if (isset($_GET['erro'])) {
            echo '<div class="mensagem erro">' . htmlspecialchars($_GET['erro']) . '</div>';
        }
        ?>

        <?php if (count($clientes) > 0): ?>
            <table class="tabela-clientes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td data-label="ID"><?php echo $cliente->id; ?></td>
                            <td data-label="Nome"><?php echo htmlspecialchars($cliente->nome); ?></td>
                            <td data-label="E-mail"><?php echo htmlspecialchars($cliente->email); ?></td>
                            <td data-label="Telefone"><?php echo htmlspecialchars($cliente->telefone); ?></td>
                            <td data-label="Status">
                                <span class="status status-<?php echo str_replace(' ', '', $cliente->status); ?>">
                                    <?php echo htmlspecialchars($cliente->status); ?>
                                </span>
                            </td>
                            <td data-label="Ações">
                                <a href="editar.php?id=<?php echo $cliente->id; ?>" class="btn btn-primary">Editar</a>
                                <a href="processa_crud.php?acao=excluir&id=<?php echo $cliente->id; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir o cliente <?php echo htmlspecialchars($cliente->nome); ?>?');">
                                    Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="mensagem erro">Nenhum cliente cadastrado ainda.</p>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Trabalho Avaliativo 3 - Desenvolvimento Web (CRUD)</p>
        </div>
    </footer>
</body>
</html>
<?php
// Fecha a conexão com o banco de dados
$conexao->close();
?>

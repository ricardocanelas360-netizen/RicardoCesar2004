<?php
// Inclui o arquivo de funções CRUD e a conexão
require_once 'funcoes_crud.php';

// 1. Verifica se o ID foi passado na URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin.php?erro=" . urlencode("ID do cliente inválido."));
    exit();
}

$id_cliente = (int)$_GET['id'];

// 2. Busca os dados do cliente
$cliente = buscarClientePorId($conexao, $id_cliente);

if (!$cliente) {
    header("Location: admin.php?erro=" . urlencode("Cliente não encontrado."));
    exit();
}

// 3. Busca a lista de status para o select
$status_list = listarStatus($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - <?php echo htmlspecialchars($cliente->nome); ?></title>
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
        <h1>Editar Cliente: <?php echo htmlspecialchars($cliente->nome); ?></h1>

        <?php
        // Exibe mensagem de erro, se houver
        if (isset($_GET['erro'])) {
            echo '<div class="mensagem erro">' . htmlspecialchars($_GET['erro']) . '</div>';
        }
        ?>

        <div class="card">
            <form action="processa_crud.php?acao=editar" method="POST" id="form-edicao">
                
                <!-- Campo oculto para enviar o ID do cliente -->
                <input type="hidden" name="id" value="<?php echo $cliente->id; ?>">

                <div class="form-group">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($cliente->nome); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente->email); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="telefone">Telefone (Opcional):</label>
                    <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($cliente->telefone); ?>">
                </div>

                <div class="form-group">
                    <label for="id_status">Status do Cliente:</label>
                    <select id="id_status" name="id_status" required>
                        <?php foreach ($status_list as $status): ?>
                            <option 
                                value="<?php echo $status->id; ?>" 
                                <?php echo ($status->id == $cliente->id_status) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($status->descricao); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="admin.php" class="btn btn-secundary" style="margin-left: 10px;">Cancelar</a>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Trabalho Avaliativo 3 - Desenvolvimento Web (CRUD)</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
<?php
// Fecha a conexão com o banco de dados
$conexao->close();
?>

<?php
// Inclui o arquivo de conexão para garantir que a conexão está estabelecida
require_once 'conexao.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Clientes - CRUD PHP/MySQL</title>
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
        <h1>Cadastrar Novo Cliente</h1>

        <?php
        // Exibe mensagem de erro, se houver
        if (isset($_GET['erro'])) {
            echo '<div class="mensagem erro">' . htmlspecialchars($_GET['erro']) . '</div>';
        }
        ?>

        <div class="card">
            <form action="processa_crud.php?acao=cadastrar" method="POST" id="form-cadastro">
                
                <div class="form-group">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="telefone">Telefone (Opcional):</label>
                    <input type="text" id="telefone" name="telefone">
                </div>
                
                <button type="submit" class="btn btn-primary">Cadastrar Cliente</button>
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
// Fecha a conexão com o banco de dados ao final da página
$conexao->close();
?>

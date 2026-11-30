<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Contato.php';
require_once __DIR__ . '/models/ContatoRepositoryInterface.php';
require_once __DIR__ . '/models/ContatoRepository.php';
require_once __DIR__ . '/controller/ContatoController.php';

try {
    $db = new Conexaobanco(); // Cria uma instância da classe Conexaobanco para gerenciar a conexão com o banco de dados
    $repo = new ContatoRepository($db); // Cria uma instância do repositório de contatos, passando a conexão com o banco de dados
    $controller = new ContatoController($repo); // Cria uma instância do controlador de contatos, passando o repositório de contatos

    $acao = $_GET['acao'] ?? 'index';

    switch ($acao) {
        case 'novo':
            $controller->novo();
            break;
        case 'criar':
            $controller->criar();
            break;
        case 'editar':
            $controller->editar((int) ($_GET['id'] ?? 0));
            break;
        case 'atualizar':
            $controller->atualizar();
            break;
        case 'excluir':
            $controller->excluir();
            break;
        default:
            $controller->index();
    }
} catch (mysqli_sql_exception $e) {
    echo 'Erro ao acessar o banco de dados: ' . htmlspecialchars($e->getMessage());
}

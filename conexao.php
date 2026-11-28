<?php

/*
    CONEXÃO COM O BANCO (PDO)

    Todo arquivo que precisa do banco faz:  require_once "conexao.php";
    e depois usa a variável $pdo.

    Este arquivo NÃO imprime nada quando dá certo.
    Se der errado, mostra uma mensagem explicando o que fazer.
*/

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/layout.php";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

} catch (PDOException $e) {

    pagina_inicio("Erro de conexão");

    if ($e->getCode() == 1049) {
        // 1049 = o banco "escola" ainda não existe
        aviso("erro",
            "O banco de dados <strong>" . h($banco) . "</strong> ainda não foi criado.<br>" .
            "Abra a página <a href=\"instalar.php\">instalar.php</a> uma vez para criá-lo.");
    } else {
        aviso("erro",
            "Não foi possível conectar ao MySQL.<br>" .
            "Verifique se o MySQL está ligado (no XAMPP, clique em <strong>Start</strong> em MySQL) " .
            "e se os dados do arquivo <strong>config.php</strong> estão corretos.");
    }

    pagina_fim();
    exit;
}

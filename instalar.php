<?php

/*
    INSTALADOR DO BANCO

    Abra esta página UMA vez no navegador (http://localhost/projeto-pdo/instalar.php).
    Ela cria o banco "escola" e a tabela "alunos" automaticamente,
    sem precisar do phpMyAdmin. Pode ser aberta de novo sem problemas:
    se tudo já existe, nada é apagado.
*/

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/layout.php";

pagina_inicio("Instalação do banco");

try {

    // Conecta SEM escolher um banco, porque ele pode ainda não existir.
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $usuario,
        $senha,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // 1) Cria o banco (se ainda não existir).
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$banco`
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo->exec("USE `$banco`");

    // 2) Cria a tabela (se ainda não existir).
    $pdo->exec("CREATE TABLE IF NOT EXISTS alunos (
                    id    INT          NOT NULL AUTO_INCREMENT,
                    nome  VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL,
                    idade INT          NOT NULL,
                    PRIMARY KEY (id),
                    UNIQUE KEY uk_alunos_email (email)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $total = $pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();

    aviso("sucesso",
        "Banco <strong>" . h($banco) . "</strong> e tabela <strong>alunos</strong> prontos para uso.<br>" .
        "Alunos cadastrados no momento: <strong>" . (int) $total . "</strong>.");

} catch (PDOException $e) {

    aviso("erro",
        "Não foi possível instalar o banco.<br>" .
        "Verifique se o MySQL está ligado e se o usuário e a senha em " .
        "<strong>config.php</strong> estão corretos.<br><br>" .
        "<small>Detalhe técnico: " . h($e->getMessage()) . "</small>");
}

pagina_fim();

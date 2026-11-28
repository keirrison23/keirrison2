<?php

/*
    LISTAR ALUNOS (READ)

    Busca todos os alunos no banco e mostra em uma tabela.
    O ID mostrado aqui é o que você usa nas telas de atualizar e excluir.
*/

require_once "conexao.php";

pagina_inicio("Alunos Cadastrados", true);

try {

    $sql = "SELECT id, nome, email, idade FROM alunos ORDER BY nome";

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $alunos = $stmt->fetchAll();

} catch (PDOException $e) {

    aviso("erro", "Não foi possível consultar os alunos.");
    pagina_fim();
    exit;
}

if (count($alunos) === 0) {

    aviso("info", "Nenhum aluno cadastrado ainda. <a href=\"cadastrar.html\">Cadastrar o primeiro aluno</a>");

} else {

    echo '    <p class="resumo">' . count($alunos) . ' aluno(s) cadastrado(s)</p>' . "\n";
    echo '    <div class="tabela">' . "\n";
    echo '        <table>' . "\n";
    echo '            <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Idade</th></tr></thead>' . "\n";
    echo '            <tbody>' . "\n";

    foreach ($alunos as $aluno) {
        echo '                <tr>';
        echo '<td>' . (int) $aluno['id'] . '</td>';
        echo '<td>' . h($aluno['nome']) . '</td>';
        echo '<td>' . h($aluno['email']) . '</td>';
        echo '<td>' . (int) $aluno['idade'] . '</td>';
        echo '</tr>' . "\n";
    }

    echo '            </tbody>' . "\n";
    echo '        </table>' . "\n";
    echo '    </div>' . "\n";
}

pagina_fim();

<?php

/*
    EXCLUIR ALUNO (DELETE)

    Recebe o ID do formulário excluir.html (POST) e apaga o aluno.
*/

require_once "conexao.php";

pagina_inicio("Excluir Aluno");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    aviso("erro", "Preencha o formulário de exclusão para enviar os dados.");
    pagina_fim("excluir.html", "Ir para a exclusão");
    exit;
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    aviso("erro", "Informe um ID válido.");
    pagina_fim("excluir.html", "Voltar");
    exit;
}

try {

    // ----- O aluno existe? -----
    $stmt = $pdo->prepare("SELECT nome FROM alunos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $aluno = $stmt->fetch();

    if (!$aluno) {
        aviso("erro", "Não existe aluno com o ID <strong>" . $id . "</strong>. Veja os IDs em <a href=\"listar.php\">Listar alunos</a>.");
        pagina_fim("excluir.html", "Voltar");
        exit;
    }

    // ----- Exclui -----
    $sql = "DELETE FROM alunos
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    aviso("sucesso", "Aluno <strong>" . h($aluno['nome']) . "</strong> excluído com sucesso.");

} catch (PDOException $e) {

    aviso("erro", "Não foi possível excluir o aluno. Tente novamente.");
}

pagina_fim();

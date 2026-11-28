<?php

/*
    ATUALIZAR E-MAIL (UPDATE)

    Recebe o ID e o novo e-mail do formulário atualizar.html (POST).
*/

require_once "conexao.php";

pagina_inicio("Atualizar E-mail");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    aviso("erro", "Preencha o formulário de atualização para enviar os dados.");
    pagina_fim("atualizar.html", "Ir para a atualização");
    exit;
}

$id        = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$novoEmail = trim($_POST['email'] ?? '');

// ----- Validação -----
if ($id === false || $id < 1) {
    aviso("erro", "Informe um ID válido.");
    pagina_fim("atualizar.html", "Voltar");
    exit;
}

if (!filter_var($novoEmail, FILTER_VALIDATE_EMAIL) || tamanho($novoEmail) > 150) {
    aviso("erro", "Informe um e-mail válido.");
    pagina_fim("atualizar.html", "Voltar");
    exit;
}

try {

    // ----- O aluno existe? -----
    $stmt = $pdo->prepare("SELECT nome FROM alunos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $aluno = $stmt->fetch();

    if (!$aluno) {
        aviso("erro", "Não existe aluno com o ID <strong>" . $id . "</strong>. Veja os IDs em <a href=\"listar.php\">Listar alunos</a>.");
        pagina_fim("atualizar.html", "Voltar");
        exit;
    }

    // ----- Outro aluno já usa esse e-mail? -----
    $stmt = $pdo->prepare("SELECT id FROM alunos WHERE email = :email AND id <> :id");
    $stmt->execute([':email' => $novoEmail, ':id' => $id]);

    if ($stmt->fetch()) {
        aviso("erro", "O e-mail <strong>" . h($novoEmail) . "</strong> já pertence a outro aluno.");
        pagina_fim("atualizar.html", "Voltar");
        exit;
    }

    // ----- Atualiza -----
    $sql = "UPDATE alunos
            SET email = :email
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $novoEmail,
        ':id'    => $id
    ]);

    aviso("sucesso",
        "E-mail de <strong>" . h($aluno['nome']) . "</strong> atualizado para <strong>" . h($novoEmail) . "</strong>.");

} catch (PDOException $e) {

    aviso("erro", "Não foi possível atualizar o cadastro. Tente novamente.");
}

pagina_fim();

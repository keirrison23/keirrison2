<?php

/*
    CADASTRAR ALUNO (CREATE)

    Recebe os dados do formulário cadastrar.html (método POST),
    valida, confere se o e-mail já existe e grava no banco.
*/

require_once "conexao.php";

pagina_inicio("Cadastrar Aluno");

// Só aceita dados enviados pelo formulário (POST).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    aviso("erro", "Preencha o formulário de cadastro para enviar os dados.");
    pagina_fim("cadastrar.html", "Ir para o cadastro");
    exit;
}

// $_POST['nome'] é o valor do campo name="nome" do formulário.
$nome  = trim($_POST['nome']  ?? '');
$email = trim($_POST['email'] ?? '');
$idade = filter_var($_POST['idade'] ?? '', FILTER_VALIDATE_INT);

// ----- Validação -----
$erros = [];

if ($nome === '' || tamanho($nome) > 100) {
    $erros[] = "Informe um nome com até 100 caracteres.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || tamanho($email) > 150) {
    $erros[] = "Informe um e-mail válido.";
}

if ($idade === false || $idade < 1 || $idade > 120) {
    $erros[] = "Informe uma idade entre 1 e 120.";
}

if ($erros) {
    aviso("erro", implode("<br>", array_map('h', $erros)));
    pagina_fim("cadastrar.html", "Voltar ao cadastro");
    exit;
}

try {

    // ----- E-mail repetido? -----
    $stmt = $pdo->prepare("SELECT id FROM alunos WHERE email = :email");
    $stmt->execute([':email' => $email]);

    if ($stmt->fetch()) {
        aviso("erro", "Já existe um aluno cadastrado com o e-mail <strong>" . h($email) . "</strong>.");
        pagina_fim("cadastrar.html", "Voltar ao cadastro");
        exit;
    }

    // ----- Grava no banco -----
    // Os :nome, :email e :idade são "parâmetros": o PDO coloca os valores
    // com segurança, evitando SQL Injection.
    $sql = "INSERT INTO alunos (nome, email, idade)
            VALUES (:nome, :email, :idade)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome'  => $nome,
        ':email' => $email,
        ':idade' => $idade
    ]);

    // lastInsertId() devolve o ID gerado automaticamente pelo banco.
    $novoId = $pdo->lastInsertId();

    aviso("sucesso",
        "Aluno <strong>" . h($nome) . "</strong> cadastrado com sucesso! (ID " . (int) $novoId . ")");

} catch (PDOException $e) {

    aviso("erro", "Não foi possível cadastrar o aluno. Tente novamente.");
}

pagina_fim();

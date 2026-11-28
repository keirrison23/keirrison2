<?php

/*
    LAYOUT COMPARTILHADO

    As páginas PHP (resultado do cadastro, lista, etc.) usam estas
    funções para ter o mesmo visual das páginas .html, sem repetir código.
*/

/* Escapa texto antes de mostrar na tela (protege contra XSS). */
function h($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/* Conta caracteres (não bytes), com ou sem a extensão mbstring. */
function tamanho($texto)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texto, 'UTF-8');
    }
    return (int) preg_match_all('/./us', $texto);
}

/* Abre a página. $largo = true deixa o cartão mais largo (para tabelas). */
function pagina_inicio($titulo, $largo = false)
{
    $classe = $largo ? ' class="largo"' : '';

    echo '<!DOCTYPE html>' . "\n";
    echo '<html lang="pt-br">' . "\n";
    echo '<head>' . "\n";
    echo '    <meta charset="UTF-8">' . "\n";
    echo '    <meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
    echo '    <title>' . h($titulo) . '</title>' . "\n";
    echo '    <link rel="stylesheet" href="style.css">' . "\n";
    echo '</head>' . "\n";
    echo '<body' . $classe . '>' . "\n\n";
    echo '    <h1>' . h($titulo) . '</h1>' . "\n\n";
}

/* Fecha a página com um link de volta. */
function pagina_fim($link = 'index.html', $texto = 'Voltar ao menu')
{
    echo "\n" . '    <a href="' . h($link) . '">' . h($texto) . '</a>' . "\n\n";
    echo '</body>' . "\n";
    echo '</html>' . "\n";
}

/* Caixa de aviso. $tipo: sucesso | erro | info */
function aviso($tipo, $mensagem)
{
    echo '    <div class="aviso ' . h($tipo) . '">' . $mensagem . '</div>' . "\n";
}

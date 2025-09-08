<?php
declare(strict_types=1);

require_once 'Livro.php';

$livros = [
    new Livro('1984', 'George Orwell'),
    new Livro('Dom Casmurro', 'Machado de Assis'),
    new Livro('O Pequeno Príncipe', 'Antoine de Saint-Exupéry'),
];

foreach ($livros as $livro) {
    echo "Livro: {$livro->getTitulo()} ({$livro->getAutor()})\n";
    echo "Escolha uma opção:\n";
    echo "  1 - Emprestar\n";
    echo "  2 - Devolver\n";
    echo "  3 - Ignorar\n";
    $opcao = (int) readline("Digite a opção: ");

    switch ($opcao) {
        case 1:
            $sucesso = $livro->emprestar();
            if ($sucesso) {
                echo "Livro '{$livro->getTitulo()}' emprestado com sucesso.\n";
            } else {
                echo "Livro '{$livro->getTitulo()}' já estava emprestado.\n";
            }
            break;

        case 2:
            $livro->devolver();
            echo "Livro '{$livro->getTitulo()}' devolvido.\n";
            break;

        case 3:
        default:
            echo "Nenhuma ação para '{$livro->getTitulo()}'.\n";
            break;
    }

    echo "-------------------------\n";
}

echo "\n Relatório final \n\n"; 

foreach ($livros as $livro) {
    echo "Título: " . $livro->getTitulo() . PHP_EOL;
    echo "Autor:  " . $livro->getAutor() . PHP_EOL;

    if ($livro->estaEmprestado()) {
        echo "Situação: Emprestado\n";
    } else {
        echo "Situação: Disponível\n";
    }

    echo "-------------------------\n";
}

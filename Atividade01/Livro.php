<?php
declare(strict_types=1);

class Livro
{
    // atributos 
    private string $titulo;
    private string $autor;
    private bool $emprestado;

    // construtor
    public function __construct(string $titulo, string $autor)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->emprestado = false;
    }

    public function emprestar(): bool
    {
        if ($this->emprestado) {
            return false; 
        }
        $this->emprestado = true;
        return true;
    }

    public function devolver(): void
    {
        $this->emprestado = false;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }
    
    public function estaEmprestado(): bool
    {
        return $this->emprestado;
    }
}

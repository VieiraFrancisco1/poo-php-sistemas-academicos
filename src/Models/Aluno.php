<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Avaliavel;
use App\Traits\LogTrait;

class Aluno extends Pessoa implements Avaliavel
{
    use LogTrait;

    private float $nota;

    public function __construct(string $nome, float $nota)
    {
        parent::__construct($nome);
        $this->nota = $nota;
    }

    public function getNota(): float
    {
        return $this->nota;
    }

    public function calcularSituacao(): string
    {
        if ($this->nota >= 7.0) {
            return 'Aprovado';
        }

        if ($this->nota >= 5.0) {
            return 'Recuperação';
        }

        return 'Reprovado';
    }

    public function avaliar(): string
    {
        $situacao = $this->calcularSituacao();
        $mensagem = sprintf('Aluno %s está %s.', $this->getNome(), $situacao);
        $this->log($mensagem);

        return $mensagem;
    }
}

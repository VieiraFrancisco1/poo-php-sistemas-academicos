<?php

declare(strict_types=1);

namespace App\Models;

class Turma
{
    /** @var Aluno[] */
    private array $alunos = [];

    public function adicionarAluno(Aluno $aluno): void
    {
        $this->alunos[] = $aluno;
    }

    /**
     * Retorna a lista de alunos cadastrados na turma.
     *
     * @return Aluno[]
     */
    public function listarAlunos(): array
    {
        return $this->alunos;
    }

    public function calcularMedia(): float
    {
        if (empty($this->alunos)) {
            return 0.0;
        }

        $total = array_reduce(
            $this->alunos,
            static fn(float $carry, Aluno $aluno): float => $carry + $aluno->getNota(),
            0.0
        );

        return $total / count($this->alunos);
    }
}

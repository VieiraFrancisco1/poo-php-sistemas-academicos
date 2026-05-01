<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\RelatorioInterface;
use App\Models\Turma;

class RelatorioSimples implements RelatorioInterface
{
    private Turma $turma;

    public function __construct(Turma $turma)
    {
        $this->turma = $turma;
    }

    public function gerar(): string
    {
        $alunos = $this->turma->listarAlunos();
        $linhas = [
            'Relatório Acadêmico - Turma',
            '-----------------------------------',
        ];

        foreach ($alunos as $aluno) {
            $linhas[] = sprintf(
                'Aluno: %s | Nota: %.1f | Situação: %s',
                $aluno->getNome(),
                $aluno->getNota(),
                $aluno->calcularSituacao()
            );
        }

        $linhas[] = sprintf('Média da turma: %.2f', $this->turma->calcularMedia());

        return implode("\n", $linhas) . "\n";
    }
}

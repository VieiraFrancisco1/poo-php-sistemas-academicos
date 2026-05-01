<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Turma;

// Atividade 2: Classe Turma com composição de vários alunos.
$turma = new Turma();
$turma->adicionarAluno(new Aluno('Lucas Pereira', 9.0));
$turma->adicionarAluno(new Aluno('Ana Costa', 6.2));
$turma->adicionarAluno(new Aluno('Rafael Lima', 4.8));

foreach ($turma->listarAlunos() as $aluno) {
    echo sprintf("%s - %.1f - %s\n", $aluno->getNome(), $aluno->getNota(), $aluno->calcularSituacao());
}

echo sprintf("Média da turma: %.2f\n", $turma->calcularMedia());

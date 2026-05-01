<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Turma;

$turma = new Turma();
$turma->adicionarAluno(new Aluno('Teste 1', 7.0));
$turma->adicionarAluno(new Aluno('Teste 2', 5.0));

assert(count($turma->listarAlunos()) === 2);
assert(abs($turma->calcularMedia() - 6.0) < 0.01);
echo "Atividade 2: teste concluído com sucesso.\n";

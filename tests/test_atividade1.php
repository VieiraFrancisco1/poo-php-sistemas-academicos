<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;

$aluno = new Aluno('Teste Aluno', 7.0);
assert($aluno->getNome() === 'Teste Aluno');
assert($aluno->getNota() === 7.0);
assert($aluno->calcularSituacao() === 'Aprovado');
echo "Atividade 1: teste concluído com sucesso.\n";

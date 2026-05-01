<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Professor;

$aluno = new Aluno('Teste 4', 4.0);
$professor = new Professor('Teste 4');

assert($aluno->getNome() === 'Teste 4');
assert($professor->getNome() === 'Teste 4');
assert(str_contains($aluno->avaliar(), 'Aluno'));
assert(str_contains($professor->avaliar(), 'Professor'));

echo "Atividade 4: teste concluído com sucesso.\n";

<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Professor;

// Atividade 4: Classe abstrata Pessoa e trait de log.
$aluno = new Aluno('João Medeiros', 6.7);
$professor = new Professor('Prof. Sônia');

echo 'Aluno: ' . $aluno->getNome() . "\n";
echo 'Professor: ' . $professor->getNome() . "\n";

echo $aluno->avaliar() . "\n";
echo $professor->avaliar() . "\n";

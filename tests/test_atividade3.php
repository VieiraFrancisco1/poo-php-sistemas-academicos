<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Professor;
use App\Interfaces\Avaliavel;

$objetos = [
    new Aluno('Teste A', 6.0),
    new Professor('Teste P'),
];

foreach ($objetos as $objeto) {
    assert($objeto instanceof Avaliavel);
    assert(is_string($objeto->avaliar()));
}

echo "Atividade 3: teste concluído com sucesso.\n";

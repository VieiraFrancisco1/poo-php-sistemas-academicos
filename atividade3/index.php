<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Professor;
use App\Interfaces\Avaliavel;

// Atividade 3: Interface Avaliavel e demonstração de polimorfismo.
$objetos = [
    new Aluno('Beatriz Gomes', 7.5),
    new Professor('Dr. Fernando'),
    new Aluno('Carla Torres', 5.4),
];

/** @var Avaliavel $objeto */
foreach ($objetos as $objeto) {
    echo $objeto->avaliar() . "\n";
}

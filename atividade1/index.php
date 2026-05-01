<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;

// Atividade 1: Classe Aluno com atributos privados e cálculo de situação.
$aluno = new Aluno('Mariana Silva', 8.3);

echo 'Nome: ' . $aluno->getNome() . "\n";
echo 'Nota: ' . $aluno->getNota() . "\n";
echo 'Situação: ' . $aluno->calcularSituacao() . "\n";

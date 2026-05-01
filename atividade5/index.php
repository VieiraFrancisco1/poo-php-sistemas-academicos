<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Turma;
use App\Services\RelatorioSimples;
use App\Services\SistemaAcademico;

// Atividade 5: Injeção de dependência com RelatorioInterface.
$turma = new Turma();
$turma->adicionarAluno(new Aluno('Paula Nunes', 8.9));
$turma->adicionarAluno(new Aluno('Gustavo Rocha', 5.3));
$turma->adicionarAluno(new Aluno('Fernanda Dias', 4.5));

$relatorio = new RelatorioSimples($turma);
$sistemaAcademico = new SistemaAcademico($relatorio);

$sistemaAcademico->exibirRelatorio();

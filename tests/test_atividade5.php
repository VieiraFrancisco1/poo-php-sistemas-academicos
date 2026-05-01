<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Models\Aluno;
use App\Models\Turma;
use App\Services\RelatorioSimples;
use App\Services\SistemaAcademico;

$turma = new Turma();
$turma->adicionarAluno(new Aluno('Teste 5', 9.0));

$relatorio = new RelatorioSimples($turma);
$sistema = new SistemaAcademico($relatorio);

ob_start();
$sistema->exibirRelatorio();
$output = ob_get_clean();

assert(str_contains($output, 'Relatório Acadêmico'));
echo "Atividade 5: teste concluído com sucesso.\n";

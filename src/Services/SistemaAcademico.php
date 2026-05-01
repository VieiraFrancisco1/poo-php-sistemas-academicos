<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\RelatorioInterface;

class SistemaAcademico
{
    private RelatorioInterface $relatorio;

    public function __construct(RelatorioInterface $relatorio)
    {
        $this->relatorio = $relatorio;
    }

    public function exibirRelatorio(): void
    {
        echo $this->relatorio->gerar();
    }
}

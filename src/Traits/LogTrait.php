<?php

declare(strict_types=1);

namespace App\Traits;

trait LogTrait
{
    protected function log(string $mensagem): void
    {
        echo sprintf("[LOG] %s\n", $mensagem);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Avaliavel;
use App\Traits\LogTrait;

class Professor extends Pessoa implements Avaliavel
{
    use LogTrait;

    public function avaliar(): string
    {
        $mensagem = sprintf('Professor %s está pronto para orientar a turma.', $this->getNome());
        $this->log($mensagem);

        return $mensagem;
    }
}

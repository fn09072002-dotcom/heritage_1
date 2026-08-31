<?php

namespace App\Dto;

class CommandeDTO
{
    public function __construct(
        public readonly float $prixFinal,
        public readonly bool $reductionAppliquee
    ) {
    }
}

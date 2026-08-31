<?php

namespace App\Dto;

class CommandeDTO
{
    public function __construct(
        public readonly array $panier,
        public readonly ?string $codePromo = null
    ) {
    }
}

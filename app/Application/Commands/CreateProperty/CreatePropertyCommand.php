<?php

namespace App\Application\Commands\CreateProperty;

class CreatePropertyCommand
{
    public function __construct(
        public readonly string $cadastralReference,
        public readonly string $address,
    ) {}
}

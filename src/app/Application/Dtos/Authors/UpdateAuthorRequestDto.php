<?php

namespace App\Application\Dtos\Authors;

class UpdateAuthorRequestDto
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
    ) {}
}

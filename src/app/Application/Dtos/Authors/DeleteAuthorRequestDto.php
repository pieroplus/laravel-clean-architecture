<?php

namespace App\Application\Dtos\Authors;

class DeleteAuthorRequestDto
{
    public function __construct(
        public readonly string $id
    ) {}
}

<?php

namespace App\Application\UseCases\Authors;

use App\Application\Dtos\Authors\DeleteAuthorRequestDto;

interface DeleteAuthorUseCaseInterface
{
    public function execute(DeleteAuthorRequestDto $request): void;
}

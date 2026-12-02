<?php

namespace App\Application\UseCases\Authors;

use App\Application\Dtos\Authors\AuthorResponseDto;
use App\Application\Dtos\Authors\UpdateAuthorRequestDto;

interface UpdateAuthorUseCaseInterface
{
    public function execute(UpdateAuthorRequestDto $requestDto): AuthorResponseDto;
}

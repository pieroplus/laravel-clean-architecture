<?php

namespace App\Adapters\Controllers\Authors;

use App\Adapters\Resources\AuthorResource;
use App\Application\Dtos\Authors\FindByIdAuthorRequestDto;
use App\Application\UseCases\Authors\FindByIdAuthorUseCaseInterface;

class FindByIdAuthorController
{
    public function __construct(
        private FindByIdAuthorUseCaseInterface $findByIdAuthorUseCase,
    ) {}

    public function __invoke(string $id): AuthorResource
    {
        $requestDto = new FindByIdAuthorRequestDto($id);
        $author = $this->findByIdAuthorUseCase->execute($requestDto);

        return new AuthorResource($author);
    }
}

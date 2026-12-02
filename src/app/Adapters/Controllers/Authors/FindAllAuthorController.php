<?php

namespace App\Adapters\Controllers\Authors;

use App\Adapters\Resources\AuthorResource;
use App\Application\UseCases\Authors\FindAllAuthorUseCaseInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FindAllAuthorController
{
    public function __construct(
        private FindAllAuthorUseCaseInterface $findAllAuthorUseCase,
    ) {}

    public function __invoke(): AnonymousResourceCollection
    {
        $authors = $this->findAllAuthorUseCase->execute();

        return AuthorResource::collection($authors);
    }
}

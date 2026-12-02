<?php

namespace App\Adapters\Controllers\Authors;

use App\Application\Dtos\Authors\DeleteAuthorRequestDto;
use App\Application\UseCases\Authors\DeleteAuthorUseCaseInterface;
use Illuminate\Http\Response;

class DeleteAuthorController
{
    public function __construct(
        private DeleteAuthorUseCaseInterface $deleteAuthorUseCase,
    ) {}

    public function __invoke(string $id): Response
    {
        $requestDto = new DeleteAuthorRequestDto($id);
        $this->deleteAuthorUseCase->execute($requestDto);

        return response()->noContent();
    }
}

<?php

namespace App\Adapters\Controllers\Authors;

use App\Adapters\Requests\Authors\CreateAuthorRequest;
use App\Adapters\Resources\AuthorResource;
use App\Application\Dtos\Authors\CreateAuthorRequestDto;
use App\Application\UseCases\Authors\CreateAuthorUseCaseInterface;
use Illuminate\Http\JsonResponse;

class CreateAuthorController
{
    public function __construct(
        private CreateAuthorUseCaseInterface $createAuthorUseCase,
    ) {}

    public function __invoke(CreateAuthorRequest $request): JsonResponse
    {
        $requestDto = new CreateAuthorRequestDto(name: $request->validated()['name']);
        $author = $this->createAuthorUseCase->execute($requestDto);

        return (new AuthorResource($author))
            ->response()
            ->setStatusCode(201);
    }
}

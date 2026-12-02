<?php

namespace App\Adapters\Controllers\Authors;

use App\Adapters\Requests\Authors\UpdateAuthorRequest;
use App\Adapters\Resources\AuthorResource;
use App\Application\Dtos\Authors\UpdateAuthorRequestDto;
use App\Application\UseCases\Authors\UpdateAuthorUseCaseInterface;

class UpdateAuthorController
{
    public function __construct(
        private UpdateAuthorUseCaseInterface $updateAuthorUseCase,
    ) {}

    public function __invoke(UpdateAuthorRequest $request, string $id): AuthorResource
    {
        $requestDto = new UpdateAuthorRequestDto(
            id: $id,
            name: $request->validated()['name'],
        );
        $author = $this->updateAuthorUseCase->execute($requestDto);

        return new AuthorResource($author);
    }
}

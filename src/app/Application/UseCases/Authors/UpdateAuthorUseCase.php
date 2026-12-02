<?php

namespace App\Application\UseCases\Authors;

use App\Application\Dtos\Authors\AuthorResponseDto;
use App\Application\Dtos\Authors\UpdateAuthorRequestDto;
use App\Application\Exceptions\Authors\AuthorNotFoundException;
use App\Application\Utils\TransactionManagerInterface;
use App\Domain\Repositories\AuthorRepositoryInterface;
use Override;

class UpdateAuthorUseCase implements UpdateAuthorUseCaseInterface
{
    public function __construct(
        private TransactionManagerInterface $transactionManager,
        private AuthorRepositoryInterface $authorRepository
    ) {}

    #[Override]
    public function execute(UpdateAuthorRequestDto $requestDto): AuthorResponseDto
    {
        $author = $this->authorRepository->findById($requestDto->id);
        if ($author === null) {
            throw new AuthorNotFoundException;
        }
        $author->setName($requestDto->name);
        $author->setUpdatedAt();

        $this->transactionManager->transaction(
            function () use ($author) {
                $this->authorRepository->update($author);
            }
        );

        return new AuthorResponseDto(
            id: $author->getId(),
            name: $author->getName(),
            createdAt: $author->getCreatedAt(),
            updatedAt: $author->getUpdatedAt(),
        );

    }
}

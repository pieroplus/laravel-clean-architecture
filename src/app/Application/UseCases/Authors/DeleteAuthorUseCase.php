<?php

namespace App\Application\UseCases\Authors;

use App\Application\Dtos\Authors\DeleteAuthorRequestDto;
use App\Application\Exceptions\Authors\AuthorDeleteException;
use App\Application\Exceptions\Authors\AuthorNotFoundException;
use App\Application\Utils\TransactionManagerInterface;
use App\Domain\Repositories\AuthorRepositoryInterface;
use Override;
use Throwable;

class DeleteAuthorUseCase implements DeleteAuthorUseCaseInterface
{
    public function __construct(
        private TransactionManagerInterface $transactionManager,
        private AuthorRepositoryInterface $authorRepository
    ) {}

    #[Override]
    public function execute(DeleteAuthorRequestDto $request): void
    {
        $id = $request->id;
        try {

            $isDeleted = $this->transactionManager->transaction(
                fn (): bool => $this->authorRepository->delete($id)
            );
        } catch (Throwable $e) {
            throw new AuthorDeleteException(previous: $e);
        }
        if (! $isDeleted) {
            throw new AuthorNotFoundException;
        }

    }
}

<?php

namespace App\Application\Exceptions\Authors;

use RuntimeException;
use Throwable;

class AuthorDeleteException extends RuntimeException
{
    public function __construct(
        string $message = '著者の削除に失敗しました。',
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}

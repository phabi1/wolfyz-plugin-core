<?php

namespace Wolf\Core\Db\Exception;

class DuplicateEntryException extends DbException
{
    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
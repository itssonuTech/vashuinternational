<?php

declare(strict_types=1);

namespace Gl\Domain;

final class ValidationException extends \RuntimeException
{
    /** @param array<string, string> $errors field => message */
    public function __construct(private array $errors, string $message = 'Validation failed')
    {
        parent::__construct($message);
    }

    /** @param array<string, string> $errors */
    public static function of(array $errors): self
    {
        return new self($errors);
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}

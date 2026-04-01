<?php

namespace DefaultValidator\Validators;

use DefaultValidator\Validator\AbstractValidator;

class RequireValidator extends AbstractValidator
{

    protected string $message = 'Поле :field обязательно';

    public function rule(): bool
    {
        return !empty($this->value);
    }
}
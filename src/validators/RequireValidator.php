<?php

namespace BasicValidators\Validators;

use BasicValidators\Validator\AbstractValidator;

class RequireValidator extends AbstractValidator
{

    protected string $message = 'Поле :field обязательно';

    public function rule(): bool
    {
        return !empty($this->value);
    }
}
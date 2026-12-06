<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    public function required(string $field, string $value, string $label, int $max = 255): void
    {
        if ($value === '') {
            $this->errors[$field] = $label . ' est obligatoire.';
        } elseif (mb_strlen($value) > $max) {
            $this->errors[$field] = $label . ' est trop long (' . $max . ' caractères maximum).';
        }
    }

    public function email(string $field, string $value): void
    {
        if ($value === '' || !filter_var($value, FILTER_VALIDATE_EMAIL) || mb_strlen($value) > 254 || preg_match('/[\r\n]/', $value)) {
            $this->errors[$field] = 'Saisissez une adresse email valide, par exemple nom@exemple.com.';
        }
    }

    public function in(string $field, string $value, array $allowed, string $label): void
    {
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = 'Choisissez ' . $label . ' dans la liste.';
        }
    }

    public function minLength(string $field, string $value, int $min, string $message): void
    {
        if (mb_strlen($value) < $min) {
            $this->errors[$field] = $message;
        }
    }

    public function error(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }
}

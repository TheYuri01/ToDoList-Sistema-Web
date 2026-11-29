<?php
declare(strict_types=1);

const ALLOWED_DOMAINS = [
    'gmail.com', 'outlook.com', 'outlook.com.br', 'hotmail.com', 'hotmail.com.br', 'icloud.com',
    'live.com', 'yahoo.com', 'yahoo.com.br', 'proton.me', 'protonmail.com', 'bol.com.br', 'uol.com.br',
];

function is_valid_email(string $email): bool
{
    if (preg_match('/^[a-z0-9._%+-]+@([a-z0-9.-]+)$/i', trim($email), $m) !== 1) {
        return false;
    }
    return in_array(strtolower($m[1]), ALLOWED_DOMAINS, true);
}

function is_valid_password(string $password): bool
{
    return mb_strlen($password, 'UTF-8') >= 6;
}

function initial_of(string $name): string
{
    $first = mb_substr(trim($name), 0, 1, 'UTF-8');
    return $first !== '' ? mb_strtoupper($first, 'UTF-8') : '?';
}
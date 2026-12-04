<?php

declare(strict_types=1);

/**
 * @param  array<int, int>  $numbers
 * @return array<int, int>
 */
function insertZeroAfterPositive(array $numbers): array
{
    $result = [];
    foreach ($numbers as $num) {
        $result[] = $num;
        if ($num > 0) {
            $result[] = 0;
        }
    }

    return $result;
}

function getLastThreeWords(string $text): string
{
    $words = preg_split('/\s+/', trim($text)) ?: [];

    return implode(' ', array_slice($words, -3));
}

function digitsFirstLettersLast(string $input): string
{
    $chars = mb_str_split($input);
    $digits = array_filter($chars, static fn (string $ch): bool => ctype_digit($ch));
    $letters = array_filter($chars, static fn (string $ch): bool => ! ctype_digit($ch));

    return implode('', $digits).implode('', $letters);
}

<?php

namespace app\responses;

class ErrorResponse
{
    public static function fromMessage(string $message): array
    {
        return [
            'error' => $message,
        ];
    }
}

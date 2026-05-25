<?php

declare(strict_types=1);

namespace DMelin\Tantrum;

use RuntimeException;
use Throwable;

class Tantrum extends RuntimeException
{
    private int $rage;

    public function __construct(string $message, int $rage = 1, ?Throwable $previous = null)
    {
        $this->rage = max(1, min(3, $rage));

        $formattedMessage = $this->formatMessage($message);

        parent::__construct($formattedMessage, 0, $previous);
    }

    private function formatMessage(string $message): string
    {
        return match ($this->rage) {
            1 => $this->applyLevel1($message),
            2 => $this->applyLevel2($message),
            3 => '٩(ఠ益ఠ)۶ ' . $this->applyLevel3($message),
        };
    }

    private function applyLevel1(string $message): string
    {
        $message = strtoupper($message);
        $message = str_replace('.', '!', $message);

        return rtrim($message, '!') . '!';
    }

    private function applyLevel2(string $message): string
    {
        $message = strtoupper($message);
        $message = str_replace('.', '!', $message);
        $message = str_replace(' ', '. ', $message);

        return rtrim($message, '!') . '!';
    }

    private function applyLevel3(string $message): string
    {
        $message = strtoupper($message);
        $message = str_replace('.', '!', $message);
        $message = str_replace(' ', '! ', $message);

        return rtrim($message, '!') . '!!!';
    }
}

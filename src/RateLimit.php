<?php

declare(strict_types=1);

namespace KyanoDigital\WeFact;

use Psr\Http\Message\ResponseInterface;

/**
 * Rate limit state reported by the WeFact API on a response.
 *
 * @see https://developer.wefact.com/limits
 */
final readonly class RateLimit
{
    public function __construct(
        public ?int $remainingMinute,
        public ?int $remainingHour,
        public ?int $resetMinute,
        public ?int $resetHour,
    ) {}

    public static function fromResponse(ResponseInterface $response): self
    {
        $header = static function (string $name) use ($response): ?int {
            $value = $response->getHeaderLine($name);

            return is_numeric($value) ? (int) $value : null;
        };

        return new self(
            remainingMinute: $header('API-RateLimit-Remaining-Minute'),
            remainingHour: $header('API-RateLimit-Remaining-Hour'),
            resetMinute: $header('API-RateLimit-Reset-Minute'),
            resetHour: $header('API-RateLimit-Reset-Hour'),
        );
    }
}

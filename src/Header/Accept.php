<?php
declare(strict_types = 1);

namespace Innmind\Http\Header;

use Innmind\Http\{
    Header,
    Header\Accept\MediaType,
};
use Innmind\Immutable\Sequence;

/**
 * @psalm-immutable
 */
final class Accept implements Custom
{
    /**
     * @param Sequence<MediaType> $values
     */
    private function __construct(
        private Sequence $values,
    ) {
    }

    /**
     * @psalm-pure
     * @no-named-arguments
     */
    #[\NoDiscard]
    public static function of(MediaType $first, MediaType ...$values): self
    {
        return new self(Sequence::of($first, ...$values));
    }

    #[\Override]
    #[\NoDiscard]
    public function normalize(): Header
    {
        return Header::of(
            'Accept',
            ...$this
                ->values
                ->map(static fn($value) => Value::of($value->toString()))
                ->toList(),
        );
    }
}

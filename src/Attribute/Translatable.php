<?php

declare(strict_types=1);

namespace Survos\Lingua\Contracts\Attribute;

/**
 * Marks a property whose string value should be registered for translation.
 *
 * Consumed by:
 *   - survos/babel-bundle  (entity property-hook storage)
 *   - survos/folio-bundle  (JSON-blob field lookup at postLoad)
 *
 * The marked value is hashed via Survos\Lingua\Core\Identity\HashUtil and
 * pushed to the Lingua server for translation.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class Translatable
{
    public function __construct(
        /** Optional disambiguator when identical text means different things in different contexts. */
        public ?string $context = null,
        /**
         * Which lingua engine should translate this field ("lecto-v2", "libre", ...). Null = the app's
         * default (survos_lingua.engine), else the server's.
         *
         * May also be a static closure or first-class callable (PHP 8.5+ allows both in attributes;
         * arrow functions are not allowed), called when the string is registered:
         *     fn(string $text, string $sourceLocale, string $targetLocale, object $entity): ?string
         * e.g. #[Translatable(engine: EnginePolicy::forTitle(...))]
         */
        public string|\Closure|null $engine = null,
    ) {
    }

    /** The engine for one string and target locale, or null for the default. */
    public function engineFor(string $text, string $sourceLocale, string $targetLocale, object $entity): ?string
    {
        $engine = $this->engine instanceof \Closure ? ($this->engine)($text, $sourceLocale, $targetLocale, $entity) : $this->engine;

        return \is_string($engine) && '' !== $engine ? $engine : null;
    }
}

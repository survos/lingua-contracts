<?php

declare(strict_types=1);

namespace Survos\Lingua\Contracts\Dto;

/**
 * Minimal request DTO for batching translations.
 *
 * - $source: source locale (e.g. "en")
 * - $target: list of target locales (e.g. ["es","fr"])
 * - $texts: list of input strings
 * - $engine: engine identifier (e.g. "libre")
 * - $insertNewStrings: whether server may create missing Source rows
 * - $forceDispatch: whether server should re-queue even if already translated
 * - $transport: messenger transport name override (optional)
 * - $callbackUrl: where to POST translation.completed when these finish (optional)
 * - $refs: caller's own key per text, positionally aligned with $texts (optional)
 */
final class BatchRequest
{
    /**
     * @param list<string> $target
     * @param list<string> $texts
     * @param list<string> $refs
     */
    public function __construct(
        public string $source = 'en',
        public array $target = [],
        public array $texts = [],
        public ?string $engine = null,
        public bool $insertNewStrings = true,
        public bool $forceDispatch = false,
        public ?string $transport = null,
        /**
         * Absolute URL of the caller's `/webhook/lingua` endpoint.
         *
         * Supplying it turns this batch from fire-and-poll into fire-and-be-told: the server
         * records a subscription per (text × target locale) and POSTs a signed
         * `translation.completed` when they finish, instead of the caller running `lingua:pull`
         * on a timer and mostly finding nothing. Omitting it keeps the old polling behaviour
         * exactly — no subscription rows are written.
         */
        public ?string $callbackUrl = null,
        /**
         * The caller's OWN identifier for each text, in the same order as $texts.
         *
         * Echoed back verbatim in the webhook. This exists because the server identifies a
         * string by a content hash while the caller identifies it by its own key (babel's
         * `Str.code`), and those are not the same value — reconciling them is precisely the
         * hash→code map `lingua:pull` has to rebuild on every run. Sending the key once, up
         * front, removes that step from the notification path.
         *
         * Required in practice whenever $callbackUrl is set; without it the server has nothing
         * useful to name the translation by and the subscription is skipped.
         */
        public array $refs = [],
    ) {
    }
}

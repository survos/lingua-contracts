<?php

declare(strict_types=1);

namespace Survos\Lingua\Contracts\Http;

/**
 * Wire-level constants for the Lingua HTTP API.
 * Keep this framework-agnostic and stable.
 *
 * These previously read '/api/lingua/batch' and '/api/lingua/pull' -- routes that have never
 * existed on any server -- while the real paths lived as a second set of constants on
 * LinguaClient. Nothing referenced these, so nothing broke; they were simply wrong.
 *
 * Corrected rather than shared. Neither end reads them at runtime: the lingua server declares
 * its routes as literals and LinguaClient keeps its own, because apps run on published vendor
 * copies and a stale lingua-contracts would otherwise relocate a live endpoint on one side
 * only. Treat these as the documented wire contract to check against, not as a live constant
 * to wire in -- until a Phase 3 release makes contracts the real owner.
 */
final class LinguaApi
{
    public const ROUTE_BATCH = '/batch-translate';
    public const ROUTE_PULL = '/babel/pull';

    public const HEADER_API_KEY = 'X-Api-Key';

    public const PARAM_LOCALE = 'locale';
    public const PARAM_ENGINE = 'engine';

    private function __construct()
    {
    }
}

<?php

namespace App\Support;

/** Marks a result that ShopCache::remember() must hand back without storing it (an error answer). */
final class Uncached
{
    public function __construct(public readonly mixed $value)
    {
    }
}

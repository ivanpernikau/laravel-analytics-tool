<?php

declare(strict_types=1);

namespace AnalyticsTool\Contracts;

interface CollectorInterface
{
    public function register(): void;
}

<?php

declare(strict_types=1);

namespace LaravelExamples\FeatureRollouts;

use Illuminate\Config\Repository;
use InvalidArgumentException;

final class FeatureBucket
{
    public function __construct(private readonly Repository $config)
    {
    }

    public function enabled(int $workspace): bool
    {
        $percentage = $this->config->integer('features.beta_dashboard_percent', 0);

        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException('Rollout percentage must be 0 to 100.');
        }

        $bucket = hexdec(substr(hash('sha256', "beta-dashboard:{$workspace}"), 0, 6)) % 100;

        return $bucket < $percentage;
    }
}

<?php

declare(strict_types=1);

namespace LaravelExamples\FeatureRollouts\Tests;

use LaravelExamples\FeatureRollouts\FeatureBucket;
use Illuminate\Config\Repository;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class FeatureBucketTest extends TestCase
{
    public function test_handles_disabled_enabled_and_stable_rollouts(): void
    {
        $config = new Repository();
        $feature = new FeatureBucket($config);
        self::assertFalse($feature->enabled(7));
        $config->set('features.beta_dashboard_percent', 100);
        self::assertTrue($feature->enabled(7));
        $config->set('features.beta_dashboard_percent', 40);
        self::assertSame($feature->enabled(7), (new FeatureBucket($config))->enabled(7));
    }
}

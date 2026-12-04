# Roll out a feature to a stable percentage of workspaces

This Laravel 13 example contains a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use Laravel 13 and PHP 8.3 or newer.
2. Copy `FeatureBucket.php` to `app/Services/FeatureBucket.php`. Change its namespace to `App\Services` and import `App\Services\FeatureBucket` wherever you use it.
3. Add `config/features.php` with `return ['beta_dashboard_percent' => (int) env('BETA_DASHBOARD_PERCENT', 0)];`. Refresh cached config when changing the rollout.
4. Inject FeatureBucket into the previously authorized workspace dashboard controller. Keep access control separate from the rollout decision.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $showBeta = app(FeatureBucket::class)->enabled($workspace->id);
   ~~~

6. Compare separate requests for one workspace at 0, 40, and 100 percent. The 40 percent decision should be stable for that workspace. Copy `FeatureBucketTest.php` to `tests/Unit/FeatureBucketTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=FeatureBucketTest`.

[Laravel documentation](https://laravel.com/docs/13.x/configuration)

<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View as ViewInstance;
use Pdo\Mysql;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->assertProductionMySqlTlsConfiguration();

        View::composer('components.admin-nav', function (ViewInstance $view): void {
            $view->with(
                'actionableOrderCount',
                Order::query()->where('status', 'Pending')->count()
            );
        });

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }

    private function assertProductionMySqlTlsConfiguration(): void
    {
        if (! app()->environment('production')) {
            return;
        }

        if (config('database.default') !== 'mysql') {
            throw new \RuntimeException('Production must use the MySQL database connection.');
        }

        if (! extension_loaded('pdo_mysql')) {
            throw new \RuntimeException('Production MySQL requires the PDO MySQL driver.');
        }

        $sslCaAttribute = $this->mysqlPdoAttribute('ATTR_SSL_CA', 'MYSQL_ATTR_SSL_CA');
        $sslVerificationAttribute = $this->mysqlPdoAttribute(
            'ATTR_SSL_VERIFY_SERVER_CERT',
            'MYSQL_ATTR_SSL_VERIFY_SERVER_CERT'
        );

        if ($sslCaAttribute === null || $sslVerificationAttribute === null) {
            throw new \RuntimeException('Production MySQL requires PDO TLS certificate-verification support.');
        }

        $sslOptions = config('database.connections.mysql.options', []);
        $caPath = $sslOptions[$sslCaAttribute] ?? null;

        if (! is_string($caPath) || trim($caPath) === '' || ! is_file($caPath) || ! is_readable($caPath)) {
            throw new \RuntimeException('Production MySQL requires a readable TLS CA certificate.');
        }

        if (($sslOptions[$sslVerificationAttribute] ?? false) !== true) {
            throw new \RuntimeException('Production MySQL server-certificate verification must be enabled.');
        }
    }

    private function mysqlPdoAttribute(string $driverAttribute, string $legacyAttribute): ?int
    {
        $driverConstant = Mysql::class.'::'.$driverAttribute;

        if (defined($driverConstant)) {
            return constant($driverConstant);
        }

        $legacyConstant = \PDO::class.'::'.$legacyAttribute;

        if (defined($legacyConstant)) {
            return constant($legacyConstant);
        }

        return null;
    }
}

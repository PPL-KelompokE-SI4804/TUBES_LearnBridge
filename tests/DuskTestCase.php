<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use App\Models\User;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;
use RuntimeException;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Satu-satunya database yang boleh dipakai Dusk. DatabaseMigrations menjalankan
     * migrate:fresh (menghapus semua tabel), jadi database development tidak boleh tersentuh.
     */
    public const DUSK_DATABASE = 'learnbridge_dusk';

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Pengaman: hentikan test SEBELUM migrasi bila koneksi bukan database khusus Dusk.
     * Terjadi misalnya bila test dijalankan lewat vendor/bin/phpunit (tanpa .env.dusk.local)
     * atau bila konfigurasi ter-cache (bootstrap/cache/config.php).
     */
    public function createApplication()
    {
        $app = parent::createApplication();
        $connection = $app['config']->get('database.default');
        $database = $app['config']->get("database.connections.{$connection}.database");

        if ($database !== self::DUSK_DATABASE) {
            throw new RuntimeException(
                "Dusk dihentikan: database aktif [{$connection}:{$database}] bukan [".self::DUSK_DATABASE.']. '
                .'Jalankan lewat "php artisan dusk" dengan .env.dusk.local, dan pastikan tidak ada config cache (php artisan config:clear).'
            );
        }

        return $app;
    }

    private static bool $serverChecked = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (! self::$serverChecked) {
            $this->assertServerUsesDuskDatabase();
            self::$serverChecked = true;
        }

        $this->resetReusedBrowsers();
    }

    /**
     * Dusk memakai ulang browser utama antar-test dalam satu kelas. Kosongkan cookie dan
     * penyimpanan browser (mis. draft catatan di localStorage) agar setiap test independen
     * dan tidak bergantung pada urutan.
     */
    private function resetReusedBrowsers(): void
    {
        foreach (static::$browsers ?? [] as $browser) {
            $browser->visit('/certificates/verify');
            $browser->script('window.localStorage.clear(); window.sessionStorage.clear();');
            $browser->driver->manage()->deleteAllCookies();
        }
    }

    /**
     * Pengaman kedua: server (php artisan serve) membaca .env sendiri. Pastikan server juga
     * memakai database Dusk sebelum browser menekan tombol apa pun: buat user penanda di
     * database Dusk, login sebagai id itu lewat rute bawaan Dusk, lalu cocokkan email-nya.
     */
    private function assertServerUsesDuskDatabase(): void
    {
        $marker = User::factory()->create(['email' => 'dusk-guard-'.Str::lower(Str::random(10)).'@example.test']);
        $client = Http::withOptions(['cookies' => new CookieJar])->timeout(10)->baseUrl($this->baseUrl());

        try {
            // Login memakai email penanda yang hanya ada di database Dusk; di database lain login gagal.
            $client->get('/_dusk/login/'.rawurlencode($marker->email));
            $loggedInId = $client->get('/_dusk/user')->json('id');
        } catch (ConnectionException $e) {
            throw new RuntimeException('Server Dusk tidak dapat dihubungi di '.$this->baseUrl().'. Jalankan "php artisan serve --host=127.0.0.1 --port=8000" di terminal lain.', 0, $e);
        } finally {
            $marker->delete();
        }

        if ((int) $loggedInId !== (int) $marker->id) {
            throw new RuntimeException('Dusk dihentikan: server di '.$this->baseUrl().' tidak memakai database ['.self::DUSK_DATABASE.']. Hentikan server lain di port itu, jalankan ulang php artisan serve, dan pastikan tidak ada config cache.');
        }
    }

    /**
     * Berkas QR sertifikat ditulis server ke storage/app/public/certificates.
     * Hapus berkas milik sertifikat yang dibuat test ini agar folder storage tetap bersih.
     */
    protected function tearDown(): void
    {
        if ($this->app && Schema::hasTable('certificates')) {
            $paths = DB::table('certificates')->whereNotNull('qr_path')->pluck('qr_path')->all();
            if ($paths !== []) {
                Storage::disk('public')->delete($paths);
            }
        }

        parent::tearDown();
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}

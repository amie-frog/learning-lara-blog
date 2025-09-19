<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

// Load encrypted .env if .env doesn't exist
if (!file_exists(__DIR__ . '/../.env') && file_exists(__DIR__ . '/../.env.encrypted')) {
    $encryptedEnv = file_get_contents(__DIR__ . '/../.env.encrypted');

    // ✅ Read APP_KEY from .env.key
    $keyPath = __DIR__ . '/../.env.key';
    if (file_exists($keyPath)) {
        $keyFileContents = file_get_contents($keyPath);
        if (str_starts_with($keyFileContents, 'APP_KEY=')) {
            $appKey = trim(substr($keyFileContents, strlen('APP_KEY=')));
            putenv("APP_KEY=$appKey");
            $_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = $appKey;
        }
    }

    // You must set APP_KEY in environment or in server
    if (!env('APP_KEY')) {
        fwrite(STDERR, "❌ APP_KEY is not set. Cannot decrypt .env.encrypted.\n");
        exit(1);
    }

    try {
        $decryptedEnv = decrypt($encryptedEnv);

        foreach (explode("\n", $decryptedEnv) as $line) {
            if (trim($line) === '' || str_starts_with($line, '#')) continue;

            [$name, $value] = explode('=', $line, 2);
            putenv("$name=$value");
            $_ENV[$name] = $_SERVER[$name] = $value;
        }

        fwrite(STDOUT, "✅ Decrypted and loaded .env.encrypted\n");
    } catch (\Exception $e) {
        fwrite(STDERR, "❌ Failed to decrypt .env.encrypted: " . $e->getMessage() . "\n");
        exit(1);
    }
}


/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

return $app;

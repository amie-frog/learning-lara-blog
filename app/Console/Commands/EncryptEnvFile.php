<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;

class EncryptEnvFile extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'env:encrypt-secure';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Encrypt the .env file into .env.encrypted using Laravel Crypt';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $envPath = base_path('.env');
        $encryptedPath = base_path('.env.encrypted');
        $keyPath = base_path('.env.key');

        if (!File::exists($envPath)) {
            $this->error('.env file not found.');
            return 1;
        }

        $envContents = File::get($envPath);
        $key = config('app.key');

        if (!$key) {
            $this->error('APP_KEY is not set in your current environment.');
            return 1;
        }

        $encrypted = Crypt::encryptString($envContents);
        File::put($encryptedPath, $encrypted);
        $this->info('✅ .env has been encrypted to .env.encrypted');

        return 0;
    }
}

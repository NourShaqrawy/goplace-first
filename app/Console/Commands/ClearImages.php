<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Service;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ClearImages extends Command
{
    protected $signature = 'images:clear {--force : Skip the confirmation prompt}';

    protected $description = 'Delete all uploaded images (services, categories, users, topup receipts) and reset their DB columns';

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('This will permanently delete ALL uploaded images and reset the related DB columns. Continue?')) {
            $this->info('Aborted.');
            return self::SUCCESS;
        }

        $disk = Storage::disk('public');

        foreach (['categories', 'services', 'users', 'receipts'] as $directory) {
            $disk->deleteDirectory($directory);
        }

        Category::query()->update(['image' => null]);
        Service::query()->update(['main_image' => null, 'other_images' => null]);
        User::query()->update(['image' => null]);
        Topup::query()->update(['receipt_image' => null]);

        $this->info('All images have been deleted and related columns reset.');

        return self::SUCCESS;
    }
}

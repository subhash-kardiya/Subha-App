<?php

namespace App\Console\Commands;

use App\ImagePath;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateProductImagesToCloud extends Command
{
    protected $signature = 'products:migrate-images-to-cloud {--dry-run : Run without making changes}';

    protected $description = 'Migrate local product images to cloud storage';

    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $products = Product::whereNotNull('image')
            ->where('image', '!=', '')
            ->get();

        $this->info("Found {$products->count()} products with images");

        $migrated = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($products as $product) {
            if (ImagePath::isRemote($product->image)) {
                $this->line("Skipping product {$product->id} ({$product->name}) - already remote");
                $skipped++;
                continue;
            }

            $localPath = ImagePath::storagePath($product->image);

            if (!$localPath) {
                $this->warn("Skipping product {$product->id} ({$product->name}) - invalid local path: {$product->image}");
                $skipped++;
                continue;
            }

            $fullPath = storage_path('app/public/' . $localPath);

            if (!file_exists($fullPath)) {
                $this->error("File not found for product {$product->id} ({$product->name}): {$fullPath}");
                $errors++;
                continue;
            }

            try {
                if ($dryRun) {
                    $this->line("Would migrate product {$product->id} ({$product->name}) from {$localPath}");
                    $migrated++;
                    continue;
                }

                // Upload to S3 (assuming AWS S3 is configured)
                $cloudPath = 'products/' . basename($localPath);
                $uploaded = Storage::disk('s3')->put($cloudPath, file_get_contents($fullPath));

                if (!$uploaded) {
                    throw new \Exception('Upload failed');
                }

                $cloudUrl = Storage::disk('s3')->url($cloudPath);

                // Update product
                $product->update(['image' => $cloudUrl]);

                // Delete local file
                Storage::disk('public')->delete($localPath);

                $this->info("Migrated product {$product->id} ({$product->name}) to {$cloudUrl}");
                $migrated++;

            } catch (\Exception $e) {
                $this->error("Failed to migrate product {$product->id} ({$product->name}): {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info("Migration complete:");
        $this->info("- Migrated: {$migrated}");
        $this->info("- Skipped: {$skipped}");
        $this->info("- Errors: {$errors}");

        if ($dryRun) {
            $this->warn("This was a dry run. Run without --dry-run to perform actual migration.");
        }

        return Command::SUCCESS;
    }
}
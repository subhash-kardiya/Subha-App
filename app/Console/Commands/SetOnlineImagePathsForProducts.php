<?php

namespace App\Console\Commands;

use App\ImagePath;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetOnlineImagePathsForProducts extends Command
{
    protected $signature = 'products:set-online-images {--url= : Custom online URL pattern} {--dry-run : Run without making changes}';

    protected $description = 'Set online image paths for all products';

    public function handle()
    {
        $customUrl = $this->option('url');
        $dryRun = $this->option('dry-run');

        $products = Product::whereNotNull('image')->get();

        $this->info("Found {$products->count()} products with images");

        $updated = 0;
        $skipped = 0;

        foreach ($products as $product) {
            if (ImagePath::isRemote($product->image)) {
                $this->line("Skipping product {$product->id} ({$product->name}) - already has online path");
                $skipped++;
                continue;
            }

            // Set to custom URL or placeholder
            if ($customUrl) {
                $onlineUrl = str_replace('{id}', $product->id, $customUrl);
                $onlineUrl = str_replace('{name}', Str::slug($product->name), $onlineUrl);
            } else {
                $onlineUrl = ImagePath::placeholder($product->name);
            }

            if ($dryRun) {
                $this->line("Would update product {$product->id} ({$product->name}) to {$onlineUrl}");
            } else {
                $product->update(['image' => $onlineUrl]);
                $this->info("Updated product {$product->id} ({$product->name}) to online path");
            }

            $updated++;
        }

        $this->info("Process complete:");
        $this->info("- Updated: {$updated}");
        $this->info("- Skipped: {$skipped}");

        if ($dryRun) {
            $this->warn("This was a dry run. Run without --dry-run to apply changes.");
        }

        return Command::SUCCESS;
    }
}
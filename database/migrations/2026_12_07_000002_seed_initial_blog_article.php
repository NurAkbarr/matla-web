<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Database\Seeders\BlogInitialArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_categories') || !Schema::hasTable('blog_posts')) {
            return;
        }

        // Update brand label on default 'artikel' category if still using old name
        BlogCategory::where('slug', 'artikel')
            ->where('description', 'like', '%Matla Islamic University%')
            ->update([
                'description' => 'Artikel keislaman, panduan kuliah, dan kabar kegiatan resmi Matla Islamic Academy.',
            ]);

        // Seed initial featured article idempotently so cPanel users without SSH
        // can populate it directly via Maintenance Tools -> MIGRATE
        (new BlogInitialArticleSeeder())->run();

        // Sync cover image to cPanel public_html if deployed in split-root layout
        $sourceImage = public_path('blog-images/ai-untuk-dakwah-matla.jpg');
        $cpanelPublicHtml = '/home/cnnelcmz/public_html';
        if (is_file($sourceImage) && is_dir($cpanelPublicHtml)) {
            $destDir = $cpanelPublicHtml . '/blog-images';
            $destImage = $destDir . '/ai-untuk-dakwah-matla.jpg';
            $realSource = realpath($sourceImage);
            $realDest = realpath($destImage);

            if ($realSource !== $realDest) {
                try {
                    File::ensureDirectoryExists($destDir);
                    File::copy($sourceImage, $destImage);
                } catch (\Throwable $e) {
                    // Ignore filesystem permission issues; image can still be served if public_html is synced by cPanel
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blog_posts')) {
            BlogPost::where('slug', 'pemanfaatan-ai-untuk-dakwah-di-era-digital')->delete();
        }
    }
};

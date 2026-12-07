<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $sourceImage = public_path('blog-images/ai-untuk-dakwah-matla.jpg');
        $cpanelPublicHtml = '/home/cnnelcmz/public_html';

        if (!is_file($sourceImage) || !is_dir($cpanelPublicHtml)) {
            return;
        }

        $destDir = $cpanelPublicHtml . '/blog-images';
        $destImage = $destDir . '/ai-untuk-dakwah-matla.jpg';

        if (realpath($sourceImage) !== realpath($destImage)) {
            try {
                File::ensureDirectoryExists($destDir);
                File::copy($sourceImage, $destImage);
            } catch (\Throwable $e) {
                // Ignore filesystem permission issues
            }
        }
    }

    public function down(): void
    {
        // No destructive rollback needed for asset sync
    }
};

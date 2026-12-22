<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\View;
use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'export:static', description: 'Export the overview page as a static website.')]
class ExportStatic extends Command
{
    protected $signature = 'export:static {--keep-old : Keep files from a previous export}';

    public function handle(Filesystem $filesystem): int
    {
        $distPath = base_path('dist');

        if (! $this->option('keep-old') && $filesystem->isDirectory($distPath)) {
            $filesystem->deleteDirectory($distPath);
        }

        $filesystem->ensureDirectoryExists($distPath);

        $html = View::make('overview', [
            'documentationCategories' => config('documentation.categories', []),
        ])->render();

        $html = $this->normalizeStaticUrls($html);
        $this->assertNoLocalReferences($html, 'index.html');
        $filesystem->put($distPath.'/index.html', $html);

        $this->copyPublicAssets($filesystem, $distPath);
        $this->assertSafeExport($filesystem, $distPath);

        $fileCount = count($filesystem->allFiles($distPath));
        $this->info("Static export created at {$distPath} ({$fileCount} files).");

        return self::SUCCESS;
    }

    private function normalizeStaticUrls(string $contents): string
    {
        return (string) preg_replace(
            '/https?:\/\/(?:localhost|127\.0\.0\.1)(?::\d+)?/i',
            '',
            $contents,
        );
    }

    private function copyPublicAssets(Filesystem $filesystem, string $distPath): void
    {
        foreach ($filesystem->files(public_path()) as $file) {
            $filename = $file->getFilename();

            if (in_array($filename, ['.htaccess', 'index.php', 'hot'], true)) {
                continue;
            }

            if ($file->getExtension() === 'php') {
                continue;
            }

            $filesystem->copy($file->getPathname(), $distPath.'/'.$filename);
        }

        foreach ($filesystem->directories(public_path()) as $directory) {
            $directoryName = basename($directory);

            if ($directoryName === 'storage') {
                continue;
            }

            $filesystem->copyDirectory($directory, $distPath.'/'.$directoryName);
        }
    }

    private function assertSafeExport(Filesystem $filesystem, string $distPath): void
    {
        $forbiddenExtensions = ['env', 'log', 'php'];
        $forbiddenDirectories = ['vendor', 'node_modules', 'resources', 'storage'];

        foreach ($filesystem->allFiles($distPath) as $file) {
            $relativePath = str_replace($distPath.'\\', '', $file->getPathname());
            $relativePath = str_replace('\\', '/', $relativePath);
            $extension = strtolower($file->getExtension());

            if (in_array($extension, $forbiddenExtensions, true)) {
                throw new RuntimeException("Unsafe file found in static export: {$relativePath}");
            }

            foreach ($forbiddenDirectories as $directory) {
                if (str_starts_with($relativePath, $directory.'/')) {
                    throw new RuntimeException("Unsafe directory found in static export: {$relativePath}");
                }
            }

            $contents = $filesystem->get($file->getPathname());
            $this->assertNoLocalReferences($contents, $relativePath);
        }
    }

    private function assertNoLocalReferences(string $contents, string $relativePath): void
    {
        $patterns = [
            '/https?:\/\/(?:localhost|127\.0\.0\.1)(?::\d+)?/i',
            '/(?:\b[A-Z]:[\\\\\/]|file:\/\/\/)/',
            '/<script[^>]+src=["\'][^"\']*\/\@vite\/client[^"\']*["\']/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $contents) === 1) {
                throw new RuntimeException("Local or development reference found in {$relativePath}.");
            }
        }
    }
}

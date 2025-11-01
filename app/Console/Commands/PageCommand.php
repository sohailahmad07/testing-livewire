<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Livewire\Compiler\Compiler;
use Livewire\Finder\Finder;
use Symfony\Component\Console\Attribute\AsCommand;
use function Laravel\Prompts\text;

#[AsCommand(name: 'livewire:page')]
class PageCommand extends Command
{
    protected $signature = 'livewire:page {name? : The name of the component}';
    protected $description = 'Create a full page Livewire component';
    protected Filesystem $files;
    protected Finder $finder;
    protected Compiler $compiler;

    public function __construct()
    {
        parent::__construct();

        $this->files = app('files');

        $this->finder = app('livewire.finder');

        $this->compiler = app('livewire.compiler');
    }

    public function handle(): void
    {
        $name = $this->argument('name');
        if (! $name) {
            $name = text('What should the component be named?', required: true);
        }
        $name = $this->normalizeComponentName($name);
        $finder = $this->finder;

        $mfcPath = $finder->resolveMultiFileComponentPath($name);
        $this->info($mfcPath);

    }

    protected function componentExistsInAnyForm(string $name): bool
    {
        $finder = $this->finder;

        $mfcPath = $finder->resolveMultiFileComponentPath($name);
        $this->info($mfcPath);
//        if ($mfcPath && $this->files->exists($mfcPath) && $this->files->isDirectory($mfcPath)) {
//            return true;
//        }
//
//        $paths = $finder->resolveClassComponentFilePaths($name);
//        if (isset($paths['class']) && $this->files->exists($paths['class'])) {
//            return true;
//        }
//
//        // Note: We don't check for SFC here because SFC->MFC upgrade is a valid operation
//        return false;
    }


    protected function normalizeComponentName(string $name): string
    {
        return (string) str($name)
            ->replace('/', '.')
            ->replace('\\', '.')
            ->explode('.')
            ->map(fn ($i) => str($i)->kebab())
            ->implode('.');
    }

}

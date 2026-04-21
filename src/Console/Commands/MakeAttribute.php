<?php

namespace Gradin\LaravelArtisanCommands\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

#[Signature('make:attribute {name : The name of the attribute class}')]
#[Description('Make a new App\Attributes class')]
class MakeAttribute extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $name = $this->argument('name');

        // Get the stub content
        $stub = file_get_contents($this->getStubPath());

        // Replace the placeholder
        $content = str_replace('{{ class }}', $name, $stub);

        // Create the file path
        $filePath = App::path("Attributes/{$name}.php");

        // Ensure the directory exists
        if (! is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        // Write the file
        file_put_contents($filePath, $content);

        $this->info("Attribute [{$name}] created successfully.");
    }

    /**
     * Get the path to the stub file.
     */
    protected function getStubPath(): string
    {
        return __DIR__.'/../../Stubs/MakeAttribute.stub';
    }
}

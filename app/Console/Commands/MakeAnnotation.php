<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeAnnotation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Usage: php artisan make:annotation NameOfClass
     */
    protected $signature = 'make:annotation {name : The name of the annotation class}';

    /**
     * The console command description.
     */
    protected $description = 'Create a Swagger/OpenAPI annotation class in App\Swagger\Annotations';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));
        $directory = app_path('Swagger/Annotations');

        // Make directory if it doesn't exist
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
            $this->info("Directory created: {$directory}");
        }

        $filePath = $directory . '/' . $name . '.php';

        if (file_exists($filePath)) {
            $this->error("File already exists: {$filePath}");
            return 1;
        }

        $content = <<<PHP
<?php

namespace App\Swagger\Annotations;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/v1/xyz/abc",
 *     summary="Summary name",
 *     tags={"Summary Endpoint"},
 *     @OA\Response(response=200, description="Success")
 * )
 *
 */
class {$name}
{
    // Empty class, annotations only
}

PHP;

        file_put_contents($filePath, $content);

        $this->info("Annotation class created: {$filePath}");
        return 0;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class RepoPattern extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'class {name} {--directory=} {--route=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creating model, controller, migration, request, repository, dto classes';

    private $controller = null;
    private $model = null;
    private $migration = null;
    private $request = null;
    private $dto = null;
    private $repo = null;
    private $interface = null;
    private $event = null;
    private $directory = null;
    private $route = null;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->setClassNames();

        // creating laravel model, migrations, form request, controller classes
        $this->call('make:model', [
            'name' => $this->model,
            '--migration' => true, // Generate migration
            '--controller' => true, // Generate controller
        ]);

        $this->call('make:request', ['name' => $this->request]);

        $this->createController();
        $this->createDto();
        $this->createInterface();
        $this->createRepository();
        $this->createEvent();
        $this->registerRepositoryBinding();

        $this->info("Custom class {$this->model} generated successfully!");
    }

    private function setClassNames()
    {
        $name = $this->argument('name');

        $this->controller = $name . 'Controller';
        $this->model = $name;
        $this->migration = Str::plural(strtolower($name));
        $this->request = $name . 'Request';
        $this->dto = $name . 'Dto';
        $this->repo = $name . 'Repository';
        $this->interface = $name . 'Interface';
        $this->event = $name . 'Created';
        $this->directory = $this->option('directory') ?: 'auth.pages.' . Str::kebab(Str::plural($name));
        $this->route = $this->option('route') ?: $this->migration;
    }

    private function getStub($name)
    {
        return file_get_contents(base_path("stubs/{$name}.stub"));
    }

    private function replacePlaceholders($stub, array $replacements)
    {
        foreach ($replacements as $key => $value) {
            $stub = str_replace('{{' . $key . '}}', $value, $stub);
        }

        return $stub;
    }

    private function createController()
    {
        $stub = $this->getStub('controller.custom');

        $replacements = [
            'RequestName' => $this->request,
            'DtoName' => $this->dto,
            'interfaceName' => $this->interface,
            'directory_name' => $this->directory,
            'route_name' => $this->route,
        ];

        $stub = $this->replacePlaceholders($stub, $replacements);
        $stub = str_replace('{{ controllerName }}', $this->controller, $stub);

        $newControllerPath = app_path("Http/Controllers/{$this->controller}.php");

        // Write the modified stub to the new controller file
        file_put_contents($newControllerPath, $stub);
    }

    private function createDto()
    {
        $classPath = app_path("Dto/{$this->dto}.php");

        if (File::exists($classPath)) {
            $this->error("The {$this->dto} already exists!");
            return;
        } else {
            $dtoDirectory = app_path("Dto");
            // Check if the directory already exists.
            if (!File::exists($dtoDirectory)) {
                // Create the directory.
                File::makeDirectory($dtoDirectory);
            }

            $stub = $this->getStub('dto');
            $stub = str_replace('{{ DtoName }}', $this->dto, $stub);

            // File::put($classPath, '');
            file_put_contents($classPath, $stub);
        }
    }

    private function createInterface()
    {
        $classPath = app_path("Interfaces/{$this->interface}.php");

        if (File::exists($classPath)) {
            $this->error("The {$this->interface} already exists!");
            return;
        }

        $interfaceDirectory = app_path("Interfaces");
        if (!File::exists($interfaceDirectory)) {
            File::makeDirectory($interfaceDirectory);
        }

        $stub = $this->getStub('interface');
        $stub = str_replace('{{ interfaceName }}', $this->interface, $stub);
        $stub = str_replace('{{ dtoName }}', $this->dto, $stub);

        file_put_contents($classPath, $stub);
    }


    private function createRepository()
    {
        $classPath = app_path("Repositories/{$this->repo}.php");

        if (File::exists($classPath)) {
            $this->error("The {$this->repo} already exists!");
            return;
        } else {
            $repoDirectory = app_path("Repositories");
            // Check if the directory already exists.
            if (!File::exists($repoDirectory)) {
                // Create the directory.
                File::makeDirectory($repoDirectory);
            }

            $stub = $this->getStub('repo');

            $stub = str_replace('{{ modelDto }}', $this->dto, $stub);
            $stub = str_replace('{{ modelName }}', $this->model, $stub);
            $stub = str_replace('{{ repositoryName }}', $this->repo, $stub);
            $stub = str_replace('{{ interfaceName }}', $this->interface, $stub);

            file_put_contents($classPath, $stub);
        }
    }

    private function createEvent()
    {
        $classPath = app_path("Events/{$this->event}.php");

        if (File::exists($classPath)) {
            $this->error("The {$this->event} event already exists!");
            return;
        }

        $eventDirectory = app_path("Events");
        if (!File::exists($eventDirectory)) {
            File::makeDirectory($eventDirectory);
        }

        $stub = $this->getStub('event');
        $stub = str_replace('{{ namespace }}', 'App\\Events', $stub);
        $stub = str_replace('{{ class }}', $this->event, $stub);

        file_put_contents($classPath, $stub);
    }

    private function registerRepositoryBinding()
    {
        $providerPath = app_path('Providers/RepositoryRegisterProvider.php');
        $binding = "        \$this->app->bind(\\App\\Interfaces\\{$this->interface}::class, \\App\\Repositories\\{$this->repo}::class);";
        $provider = file_get_contents($providerPath);

        if (str_contains($provider, "\\App\\Interfaces\\{$this->interface}::class")) {
            return;
        }

        $provider = preg_replace(
            '/    }\R\R    \/\*\*\R     \* Bootstrap services\./',
            $binding . PHP_EOL . '    }' . PHP_EOL . PHP_EOL . '    /**' . PHP_EOL . '     * Bootstrap services.',
            $provider,
            1
        );

        file_put_contents($providerPath, $provider);
    }
}

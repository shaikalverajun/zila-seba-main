<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestAdminPanel extends Command
{
    protected $signature = 'app:test-admin-panel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test all Filament resources';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $resources = \Filament\Facades\Filament::getResources();
        $errors = [];

        foreach($resources as $resource) {
            try {
                $model = $resource::getModel();
                // Test Form
                if (method_exists($resource, 'form')) {
                    $resource::form(new \Filament\Schemas\Schema(app('livewire')->new('filament.admin.resources.dashboard')));
                }
                // Test Table
                if (method_exists($resource, 'table')) {
                    $resource::table(new \Filament\Tables\Table(app('livewire')->new('filament.admin.resources.dashboard')));
                }
            } catch (\Throwable $e) {
                $errors[] = "[ERROR] {$resource}: " . $e->getMessage() . " on line " . $e->getLine() . " in " . $e->getFile();
            }
        }

        if(empty($errors)) {
            $this->info("All resources loaded schemas successfully.");
        } else {
            $this->error("Errors found:\n" . implode("\n\n", $errors));
        }
    }
}

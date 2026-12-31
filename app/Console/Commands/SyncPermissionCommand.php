<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use ReflectionClass;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

#[Signature('permission:sync')]
#[Description('Sync permissions')]
class SyncPermissionCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $actions = [
            'view_all',
            'view',
            'create',
            'update',
            'delete',
            'delete_any',
            'force_delete',
            'force_delete_any',
            'restore',
            'restore_any',
            'replicate',
            'reorder',
        ];

        $models = File::allFiles(app_path('Models'));

        $modelClasses = collect($models)
            ->map(fn ($file) => 'App\\Models\\' . str_replace(
                    ['/', '.php'],
                    ['\\', ''],
                    $file->getRelativePathname()
                ))
            ->push(config('permission.models.role'))
            ->unique();

        $created = 0;

        foreach ($modelClasses as $modelClass) {
            if (!class_exists($modelClass) || !is_subclass_of($modelClass, Model::class)) {
                continue;
            }

            if (new ReflectionClass($modelClass)->isAbstract()) {
                continue;
            }

            $resource = (new $modelClass)->getTable();

            foreach ($actions as $action) {
                $permission = Permission::query()->firstOrCreate([
                    'name' => "{$resource}.{$action}",
                    'guard_name' => 'admin',
                ]);

                if ($permission->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info("Permissions synchronized. Created: {$created}");

        return self::SUCCESS;
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;
use ctf0\PackageChangeLog\PackageChangeLogServiceProvider;

class MediaManagerServiceProvider extends ServiceProvider
{
    protected $file;

    public function boot()
    {
        $this->file = $this->app['files'];

        $this->packagePublish();
        $this->extraConfigs();
        $this->socketRoute();

        if ($this->file->exists('../' .  getPublicFolder() . '/assets/vendor/MediaManager/patterns')) {
            $this->viewComp();
        }

        // append extra data
        if (!$this->app['cache']->store('file')->has('ct-mm')) {
            $this->autoReg();
        }
    }

    /**
     * publish package assets.
     *
     * @return [type] [description]
     */
    protected function packagePublish()
    {
        // config
        $this->publishes([
            __DIR__ . '/config' => config_path(),
        ], 'config');

        // database
        $this->publishes([
            __DIR__ . '/database' => storage_path('logs'),
        ], 'db');

        // public
        $this->publishes([
            __DIR__ . '/dist' => public_path('assets/vendor/MediaManager'),
        ], 'dist');

        // resources
        $this->publishes([
            __DIR__ . '/resources/assets' => resource_path('assets/vendor/MediaManager'),
        ], 'assets');


        // views
        $this->loadViewsFrom(__DIR__ . '/resources/views/Media manager', 'MediaManager');
        $this->publishes([
            __DIR__ . '/resources/views' => resource_path('views/MediaManager'),
        ], 'view');
    }

    protected function extraConfigs()
    {
        // database
        $db = storage_path('logs/MediaManager.sqlite');

        if ($this->file->exists($db)) {
            config(['database.connections.mediamanager' => [
                'driver'   => 'mysql',
                'database' => $db,
            ]]);
        }
    }

    protected function socketRoute()
    {
        Broadcast::channel('User.{id}.media', function ($user, $id) {
            return $user->id == $id;
        });
    }

    /**
     * share data with view.
     *
     */
    protected function viewComp()
    {


        $patterns = collect(
            $this->file->allFiles('../' . getPublicFolder() . '/assets/vendor/MediaManager/patterns')
            )->map(function ($item) {
                return preg_replace('/.*\/patterns/', '/assets/vendor/MediaManager/patterns/', $item->getPathName());
            });


        if(request()->path() == 'media-manager') {
            $this->userMediaManager($patterns);
        }
        elseif(request()->path() == 'admin/media-manager') {
            $this->adminMediaManager($patterns);
        }
    }



    private function adminMediaManager($patterns)
    {
        $config = $this->app['config']->get('mediaManager');
        $url    = $this->app['filesystem']
            ->disk(array_get($config, 'storage_disk'))
            ->url('/');

        view()->composer('admin pages.media manager', function ($view) use ($url, $patterns, $config) {
            $view->with([
                'base_url' => preg_replace('/\/+$/', '/', $url),
                'patterns' => json_encode($patterns)
            ]);
        });
    }

    private function userMediaManager($patterns)
    {
        $config = $this->app['config']->get('mediaManagerUser');
        $url    = $this->app['filesystem']
            ->disk(array_get($config, 'storage_disk'))
            ->url('/');


        view()->composer('pages.media manager', function ($view) use ($url, $patterns, $config) {
            $view->with([
                'base_url' => preg_replace('/\/+$/', '/', $url),
                'patterns' => json_encode($patterns)
            ]);
        });

    }


    /**
     * autoReg package resources.
     *
     * @return [type] [description]
     */
    protected function autoReg()
    {

        // run check once
        $this->app['cache']->store('file')->rememberForever('ct-mm', function () {
            return 'added';
        });
    }

    /**
     * [checkExist description].
     *
     * @param [type] $file   [description]
     * @param [type] $search [description]
     *
     * @return [type] [description]
     */
    protected function checkExist($file, $search)
    {
        return $this->file->exists($file) && !str_contains($this->file->get($file), $search);
    }

    /**
     * extra functionality.
     *
     * @return [type] [description]
     */
    public function register()
    {
        $this->app->register(PackageChangeLogServiceProvider::class);
    }
}

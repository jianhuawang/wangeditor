<?php

namespace Encore\Wang\Editor;

use Illuminate\Support\ServiceProvider;
use Encore\Admin\Admin;

class EditorServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot()
    {
        $extension = new WangEditor();
        if (!WangEditor::boot()) {
            return;
        }

        if ($views = $extension->views()) {
            $this->loadViewsFrom($views, 'wangeditor');
        }

        if ($this->app->runningInConsole() && $assets = $extension->assets()) {
            $config = $extension->configFile;
            $this->publishes(
                [
                    $assets => public_path('vendor/laravel-admin-ext/wangeditor'),
                    $config => config_path('wangeditor.php'),
                ],
                'wangeditor'
            );
        }

        $this->app->booted(function () {
            WangEditor::routes(__DIR__ . '/../routes/web.php');
        });

        Admin::booting(function () {
            Admin::css('vendor/laravel-admin-ext/wangeditor/5.1.23/style.css');
            Admin::js('vendor/laravel-admin-ext/wangeditor/5.1.23/index.js');
        });
    }
}
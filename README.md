laravel-admin extension
======
这是一个Laravel Admin 扩展，把WangEditor5集成到laravel-admin中

## 安装 Installation

```shell
composer require jianhuawang/wangeditor
```

## 生成配置文件 Generate config file
```shell
php artisan vendor:publish --provider=Encore\Wang\Editor\EditorServiceProvider --tag=wangeditor
```

confit/wangeditor.php
```php
<?php
return [
    'mode'=> 'default',// 'simple',

    'MENU_CONF'       => [
        'uploadImage' => [
            'server'           => '/admin/wangeditor/uploadImage',
            'fieldName'        => 'image',
            'maxNumberOfFiles' => 10,
            'allowedFileTypes' => ['image/*'],
            'headers'          => ['X-CSRF-TOKEN' => ''],
            'withCredentials'  => false,
            'maxFileSize'      => 10 * 1024 * 1024, // 默认 10M
        ],
        'uploadVideo' => [
            'server'           => '/admin/wangeditor/uploadVideo',
            'fieldName'        => 'video',
            'maxNumberOfFiles' => 5, // 默认 5
            'allowedFileTypes' => ['video/*'],
            'headers'          => ['X-CSRF-TOKEN' => ''],
            'withCredentials'  => false,
            'maxFileSize'      => 10 * 1024 * 1024, // 10M
        ],
    ],
];

```
## 配置 Config

在 `config/admin.php` 中添加配置
Add items to config/admim.php

```php
'extensions' => [
    'wangeditor' => [
        'enable' => true,
        'disk'   => 'admin', // config/filesystems.php中的disk
        // 加载编辑器的配置
        'config' => require(__DIR__ . '/wangeditor.php'),
    ],
],
```

## 使用 Usage

- 在app/Admin/bootstrap.php中添加下面的代码，启用WangEditor。

```php

Encore\Admin\Form::extend('weditor', Encore\Wang\Editor\Editor::class);

```

- 在控制器的form()方法中使用
```php
    protected function form()
    {

         $form = new Form(new User);

         $form->weditor('profile', '介绍');

        return $form;
    }

```


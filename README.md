laravel-admin extension
======
这是一个Laravel Admin 扩展，把WangEditor5集成到laravel-admin中

## 安装 Installation

```shell
composer require jianhuawang/wangeditor
```

## 生成配置文件 Generate config file
```shell
php artisan vendor:publish --provider=Encore\Wangeditor\PHPInfoServiceProvider
```
## 配置 Config

在 `config/admin.php` 中添加配置

```php
'extensions' => [
    'wangeditor' => [
        'enable' => true,
        // 编辑器的配置
        'config' => require(__DIR__ . '/wangeditor.php'),
    ],
],
```

## 使用 Usage

```php

```


laravel-admin extension
======
把佢Editor5集成到laravel-admin中

## 安装

```shell
composer require jianhuawang/laravel-admin-ext-wangeditor
```

## 配置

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

## 使用

```php

```


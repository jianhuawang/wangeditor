<?php

namespace Encore\Wang\Editor;

use Encore\Admin\Extension;

class WangEditor extends Extension
{
    public $name = 'wangeditor';

    public $views = __DIR__.'/../resources/views';

    public $assets = __DIR__.'/../resources/assets';

    public $configFile = __DIR__.'/config/wangeditor.php';
}

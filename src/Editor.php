<?php

namespace Encore\Wang\Editor;

use Encore\Admin\Form\Field;
use Illuminate\Support\Arr;

class Editor extends Field
{
    protected $view = 'wangeditor::editor';

    protected static $css = [
        'vendor/laravel-admin-ext/wangeditor/5.1.23/style.css',
    ];

    protected static $js = [
        'vendor/laravel-admin-ext/wangeditor/5.1.23/index.js',
    ];

    public function render()
    {
        $id = $this->formatName($this->id);

        $token    = csrf_token();
        $config   = (array) WangEditor::config('config');
        $editMode = isset($config['mode']) ? $config['mode'] : 'default';

        $menuConfig = Arr::get($config, 'MENU_CONF', []);

        $menuConfig['uploadImage']['headers']['X-CSRF-TOKEN'] = $token;
        $menuConfig['uploadVideo']['headers']['X-CSRF-TOKEN'] = $token;

        $menuConfigJson = json_encode($menuConfig);

        $config = json_encode(array_merge([
            'zIndex'              => 0,
            'uploadImgShowBase64' => true,
        ], $config, $this->options));

        $content = old($this->column, $this->value()) ;// $this->value;
        $content = str_replace("`", '', $content);
        //$content = str_replace("<div", '<p', $content);
        //$content = str_replace("</div>", '</p>', $content);
        if ($content && substr($content, 0, 2) != '<p') {
            $content = "<p style='font-size: 16px;line-height: 2;'>{$content} </p>";
        }

        $this->script = <<<EOT
$(function () {
    const { createEditor, createToolbar } = window.wangEditor

    const editorConfig = {
        placeholder: '在此输入...',
        onChange(editor) {
            const html = editor.getHtml()
            //console.log('editor content', html)
            $('#input-$id').val(html); // 也可以同步到 <textarea>
        },
        MENU_CONF: $menuConfigJson,
    }

    const editor = createEditor({
        selector: '#$id-content',
        html: `$content`,
        config: editorConfig,
        mode: '$editMode', // 'default' or 'simple'
    })

    const toolbarConfig = {

     }

    const toolbar = createToolbar({
        editor,
        selector: '#$id-toolbar',
        config: toolbarConfig,
        mode: 'default', // or 'simple'
    });

    console.log(editor.getMenuConfig('fontSize'));
    $('#{$id}-toolbar').css({
        position: 'sticky',
        top: 0,
        zIndex: 100,
        background: '#fff'
    });
    $('body>.wrapper').css({
        overflow: 'unset',
    });
});
EOT;
        return parent::render();
    }
}

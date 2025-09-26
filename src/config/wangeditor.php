<?php
return [

    'MENU_CONF'       => [
        'uploadImage' => [
            'server'           => '/admin/wangeditor/uploadImage',
            'fieldName'        => 'image',
            'maxNumberOfFiles' => 10,
            'allowedFileTypes' => ['image/*'],
            'headers'          => ['X-CSRF-TOKEN' => ''],
            'withCredentials'  => false,
            'maxFileSize'      => 10 * 1024 * 1024, // 10M
        ],
    ],


    // 以下为低版配置
    // `/upload`接口用来上传文件，上传逻辑要自己实现，可参考下面的`上传图片`
    'uploadImgServer' => '/api/upload/editor_file',

    'head',  // 标题
    'bold',  // 粗体
    'fontSize',  // 字号
    'fontName',  // 字体
    'italic',  // 斜体
    'underline',  // 下划线
    'strikeThrough',  // 删除线
    'foreColor',  // 文字颜色
    'backColor',  // 背景颜色
    'link',  // 插入链接
    'list',  // 列表
    'justify',  // 对齐方式
    'quote',  // 引用
    'emoticon',  // 表情
    'image',  // 插入图片
    'table',  // 表格
    'video',  // 插入视频
    'code',  // 插入代码
    'undo',  // 撤销
    'redo'  // 重复
];
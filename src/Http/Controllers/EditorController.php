<?php

namespace Encore\Wang\Editor\Http\Controllers;

use Encore\Admin\Layout\Content;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class EditorController extends Controller
{
    public function index(Content $content)
    {
        return $content
            ->title('Title')
            ->description('Description')
            ->body(view('wangeditor::index'));
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $image = $request->file('image');
        $path  = $image->store('wangeditor', 'admin');

        $url = Storage::disk('admin')->url($path);

        return response()->json([
            'errno' => 0,
            'data'  => [
                'url'  => $url,
                'href' => $url,
                'alt'  => $path,
            ],
        ]);
    }
    public function uploadVideo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'mimetypes:video/avi,video/mpeg,video/mp4',
        ], [], []);

        if ($validator->fails()) {
            return response()->json([
                'errno'  => 1,
                'errmsg' => $validator->errors()->first(),
                'data'   => ['url' => '', 'href' => '',],
            ]);
        }

        $video = $request->file('video');
        $path  = $video->store('wangeditor', 'admin');

        $url = Storage::url($path);

        return response()->json([
            'errno' => 0,
            'data'  => [
                'url'  => $url,
                'href' => $url,
            ],
        ]);
    }
    public function uploadFile(Request $request)
    {

        $request->validate([
            'file' => 'required|file',
        ]);

        $file = $request->file('file');
        $path = $file->store('wangeditor', 'admin');

        $url = Storage::disk('admin')->url($path);

        return [
            'error' => 0,
            'data'  => [
                'url' => $url,
            ],
        ];

    }
}
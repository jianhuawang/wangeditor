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
        $disk = config('admin.extensions.wangeditor.disk', 'admin');
        $path  = $image->store('wangeditor', $disk);

        $url = Storage::disk($disk)->url($path);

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
        $disk = config('admin.extensions.wangeditor.disk', 'admin');
        $path  = $video->store('wangeditor', $disk);

        $url = Storage::disk($disk)->url($path);

        return response()->json([
            'errno' => 0,
            'data'  => [
                'url'  => $url,
                'href' => $url,
            ],
        ]);
    }

    /**
     * upload file
     * 
     * @deprecated  not used
     * @param Request $request
     * @return void
     */
    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
        ]);

        $file = $request->file('file');
        $disk = config('admin.extensions.wangeditor.disk', 'admin');
        $path = $file->store('wangeditor', $disk);

        $url = Storage::disk($disk)->url($path);

        return [
            'error' => 0,
            'data'  => [
                'url' => $url,
            ],
        ];
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    use FileUploadTrait;

    public function index()
    {
        $notices = Notice::orderBy('is_sticky', 'desc')->orderBy('publish_date', 'desc')->get();
        return response()->json(['success' => true, 'message' => 'Notices retrieved', 'data' => $notices]);
    }

    public function show($noticeId)
    {
        $notice = Notice::find($noticeId);
        if (!$notice) return response()->json(['success' => false, 'message' => 'Notice not found'], 404);
        return response()->json(['success' => true, 'message' => 'Notice detail retrieved', 'data' => $notice]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['content'] ?? null)) $data['content'] = json_decode($data['content'], true);

        if ($request->hasFile('file')) {
            $data['file_url'] = $this->uploadFile($request->file('file'), 'notices');
        }

        $notice = Notice::create($data);
        return response()->json(['success' => true, 'message' => 'Notice created', 'data' => $notice], 201);
    }

    public function update(Request $request, $noticeId)
    {
        $notice = Notice::find($noticeId);
        if (!$notice) return response()->json(['success' => false, 'message' => 'Notice not found'], 404);

        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['content'] ?? null)) $data['content'] = json_decode($data['content'], true);

        if ($request->hasFile('file')) {
            $this->deleteFile($notice->file_url);
            $data['file_url'] = $this->uploadFile($request->file('file'), 'notices');
        }

        $notice->fill($data);
        $notice->save();

        return response()->json(['success' => true, 'message' => 'Notice updated', 'data' => $notice]);
    }

    public function destroy($noticeId)
    {
        $notice = Notice::find($noticeId);
        if (!$notice) return response()->json(['success' => false, 'message' => 'Notice not found'], 404);

        $notice->delete();
        return response()->json(['success' => true, 'message' => 'Notice deleted']);
    }
}

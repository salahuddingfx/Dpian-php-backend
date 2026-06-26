<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Gallery::query();
        if ($request->category) $query->where('category', $request->category);
        if ($request->type) $query->where('type', $request->type);

        $items = $query->orderBy('upload_date', 'desc')->get();
        return response()->json(['success' => true, 'message' => 'Gallery retrieved', 'data' => $items]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['album'] ?? null)) $data['album'] = json_decode($data['album'], true);

        if ($request->hasFile('media')) {
            $data['url'] = $this->uploadFile($request->file('media'), 'gallery');
        }

        if (empty($data['url'])) {
            return response()->json(['success' => false, 'message' => 'File or URL is required'], 400);
        }

        $item = Gallery::create($data);
        return response()->json(['success' => true, 'message' => 'Gallery item created', 'data' => $item], 201);
    }

    public function destroy($galleryId)
    {
        $item = Gallery::find($galleryId);
        if (!$item) return response()->json(['success' => false, 'message' => 'Gallery item not found'], 404);

        $this->deleteFile($item->url);
        $item->delete();
        return response()->json(['success' => true, 'message' => 'Gallery item deleted']);
    }
}

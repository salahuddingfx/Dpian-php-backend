<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use FileUploadTrait;

    public function index()
    {
        $blogs = Blog::latest()->get();
        return response()->json(['success' => true, 'message' => 'Blogs retrieved', 'data' => $blogs]);
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->first();
        if (!$blog) return response()->json(['success' => false, 'message' => 'Blog not found'], 404);
        return response()->json(['success' => true, 'message' => 'Blog details retrieved', 'data' => $blog]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['content'] ?? null)) $data['content'] = json_decode($data['content'], true);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'blogs');
        }

        $data['slug'] = $this->generateSlug($data['title']['en'] ?? '');

        $blog = Blog::create($data);
        return response()->json(['success' => true, 'message' => 'Blog created', 'data' => $blog], 201);
    }

    public function update(Request $request, $blogId)
    {
        $blog = Blog::find($blogId);
        if (!$blog) return response()->json(['success' => false, 'message' => 'Blog not found'], 404);

        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['content'] ?? null)) $data['content'] = json_decode($data['content'], true);

        if ($request->hasFile('thumbnail')) {
            $this->deleteFile($blog->thumbnail);
            $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'blogs');
        }

        if (isset($data['title']['en']) && $data['title']['en'] !== ($blog->title['en'] ?? '')) {
            $data['slug'] = $this->generateSlug($data['title']['en'], $blogId);
        }

        $blog->fill($data);
        $blog->save();

        return response()->json(['success' => true, 'message' => 'Blog updated', 'data' => $blog]);
    }

    public function destroy($blogId)
    {
        $blog = Blog::find($blogId);
        if (!$blog) return response()->json(['success' => false, 'message' => 'Blog not found'], 404);

        $blog->delete();
        return response()->json(['success' => true, 'message' => 'Blog deleted']);
    }

    private function generateSlug($text, $excludeId = null)
    {
        $slug = strtolower(trim(preg_replace('/[\s]+/', '-', preg_replace('/[^\w\u0980-\u09FF-]+/', '', $text)), '-'));
        $baseSlug = $slug ?: 'blog';
        $slug = $baseSlug;
        $attempt = 0;

        do {
            $query = Blog::where('slug', $slug);
            if ($excludeId) $query->where('id', '!=', $excludeId);
            if (!$query->exists()) break;
            $attempt++;
            $slug = $baseSlug . '-' . ($attempt > 1 ? time() : floor(time() / 1000));
        } while (true);

        return $slug;
    }
}

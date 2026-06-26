<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Partner::query();
        if (!$request->boolean('all')) {
            $query->where('is_active', true);
        }

        $list = $query->orderBy('priority')->orderBy('created_at')->get();
        return response()->json(['success' => true, 'message' => 'Partners retrieved', 'data' => $list]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (isset($data['priority'])) $data['priority'] = (int) $data['priority'];

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        $partner = Partner::create($data);
        return response()->json(['success' => true, 'message' => 'Partner created', 'data' => $partner], 201);
    }

    public function update(Request $request, $partnerId)
    {
        $partner = Partner::find($partnerId);
        if (!$partner) return response()->json(['success' => false, 'message' => 'Partner not found'], 404);

        $data = $request->all();
        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (isset($data['priority'])) $data['priority'] = (int) $data['priority'];

        if ($request->hasFile('logo')) {
            $this->deleteFile($partner->logo);
            $data['logo'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        $partner->fill($data);
        $partner->save();

        return response()->json(['success' => true, 'message' => 'Partner updated', 'data' => $partner]);
    }

    public function destroy($partnerId)
    {
        $partner = Partner::find($partnerId);
        if (!$partner) return response()->json(['success' => false, 'message' => 'Partner not found'], 404);

        $this->deleteFile($partner->logo);
        $partner->delete();
        return response()->json(['success' => true, 'message' => 'Partner deleted']);
    }
}

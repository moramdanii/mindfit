<?php

namespace App\Http\Controllers;

use App\Models\MbtiType;
use Illuminate\Http\Request;

class AdminMbtiTypeController extends Controller
{
    public function index()
    {
        $mbtiTypes = MbtiType::orderBy('type')->get();
        return view('admin.mbti-types.index', compact('mbtiTypes'));
    }

    public function create()
    {
        return view('admin.mbti-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:4|unique:mbti_types,type',
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'strengths' => 'required|string',
            'weaknesses' => 'required|string',
            'recommended_careers' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/mbti_types'), $imageName);
            $data['img'] = 'storage/mbti_types/' . $imageName;
        }

        MbtiType::create($data);

        return redirect()->route('admin.mbti-types.index')
            ->with('success', 'Tipe MBTI berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mbtiType = MbtiType::findOrFail($id);
        return view('admin.mbti-types.edit', compact('mbtiType'));
    }

    public function update(Request $request, $id)
    {
        $mbtiType = MbtiType::findOrFail($id);

        $request->validate([
            'type' => 'required|string|max:4|unique:mbti_types,type,' . $id,
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'strengths' => 'required|string',
            'weaknesses' => 'required|string',
            'recommended_careers' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('img')) {
            // Delete old image if exists
            if ($mbtiType->img && file_exists(public_path($mbtiType->img))) {
                unlink(public_path($mbtiType->img));
            }

            $image = $request->file('img');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/mbti_types'), $imageName);
            $data['img'] = 'storage/mbti_types/' . $imageName;
        }

        $mbtiType->update($data);

        return redirect()->route('admin.mbti-types.index')
            ->with('success', 'Tipe MBTI berhasil diupdate!');
    }

    public function destroy($id)
    {
        $mbtiType = MbtiType::findOrFail($id);
        $mbtiType->delete();

        return redirect()->route('admin.mbti-types.index')
            ->with('success', 'Tipe MBTI berhasil dihapus!');
    }
}

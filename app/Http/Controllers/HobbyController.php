<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use Illuminate\Http\Request;

class HobbyController extends Controller
{
    // ==================== PUBLIC PAGE ====================
    public function index()
    {
        $hobbies = Hobby::orderBy('created_at', 'desc')->get();
        return view('welcome', compact('hobbies'));
    }

    // ==================== ADMIN PAGES ====================
    public function admin()
    {
        $hobbies = Hobby::orderBy('created_at', 'desc')->get();
        return view('admin.index', compact('hobbies'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'description' => 'required|min:10',
            'category' => 'required'
        ]);

        Hobby::create($request->all());

        return redirect()->route('admin.hobbies')
            ->with('success', 'Hobi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $hobby = Hobby::findOrFail($id);
        return view('admin.edit', compact('hobby'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'description' => 'required|min:10',
            'category' => 'required'
        ]);

        $hobby = Hobby::findOrFail($id);
        $hobby->update($request->all());

        return redirect()->route('admin.hobbies')
            ->with('success', 'Hobi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $hobby = Hobby::findOrFail($id);
        $hobby->delete();

        return redirect()->route('admin.hobbies')
            ->with('success', 'Hobi berhasil dihapus!');
    }
}
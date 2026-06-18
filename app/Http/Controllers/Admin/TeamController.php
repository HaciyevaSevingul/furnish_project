<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team; 
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        Team::create($data);

        return redirect()->route('admin.teams.index')->with('success', 'Komanda üzvü uğurla əlavə edildi!');
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $team = Team::findOrFail($id);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($team->image && file_exists(public_path('images/' . $team->image))) {
                unlink(public_path('images/' . $team->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $team->update($data);

        return redirect()->route('admin.teams.index')->with('success', 'Komanda üzvü uğurla yeniləndi!');
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        
        if ($team->image && file_exists(public_path('images/' . $team->image))) {
            unlink(public_path('images/' . $team->image));
        }
        
        $team->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Komanda üzvü uğurla silindi!');
    }
}
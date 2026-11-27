<?php

namespace App\Http\Controllers;

use App\CraftPillar;
use Illuminate\Http\Request;

class CraftPillarController extends Controller
{
    public function index()
    {
        $pillars = CraftPillar::orderBy('sort_order')->orderBy('id')->paginate(15);
        return view('backend.website_settings.craft_pillars.index', compact('pillars'));
    }

    public function create()
    {
        return view('backend.website_settings.craft_pillars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'required|string',
        ]);

        CraftPillar::create([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon ?: 'las la-leaf',
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Craft Pillar has been created successfully'))->success();
        return redirect()->route('craft_pillars.index');
    }

    public function edit($id)
    {
        $pillar = CraftPillar::findOrFail($id);
        return view('backend.website_settings.craft_pillars.edit', compact('pillar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'required|string',
        ]);

        $pillar = CraftPillar::findOrFail($id);
        $pillar->update([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon ?: 'las la-leaf',
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Craft Pillar has been updated successfully'))->success();
        return redirect()->route('craft_pillars.index');
    }

    public function destroy($id)
    {
        CraftPillar::findOrFail($id)->delete();
        flash(translate('Craft Pillar has been deleted successfully'))->success();
        return redirect()->route('craft_pillars.index');
    }
}

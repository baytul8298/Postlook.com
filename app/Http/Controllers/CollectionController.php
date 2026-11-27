<?php

namespace App\Http\Controllers;

use App\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::withCount('products')->orderBy('sort_order')->orderBy('id', 'desc')->paginate(15);
        return view('backend.product.collections.index', compact('collections'));
    }

    public function create()
    {
        return view('backend.product.collections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        if (Collection::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        Collection::create([
            'name' => $request->name,
            'slug' => $slug,
            'season_label' => $request->season_label,
            'description' => $request->description,
            'banner' => $request->banner,
            'starts_at' => $request->starts_at ?: null,
            'ends_at' => $request->ends_at ?: null,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Collection has been created successfully'))->success();
        return redirect()->route('collections.index');
    }

    public function edit($id)
    {
        $collection = Collection::findOrFail($id);
        return view('backend.product.collections.edit', compact('collection'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:150',
        ]);

        $collection = Collection::findOrFail($id);
        $slug = $request->slug ? Str::slug($request->slug) : $collection->slug;

        $collection->update([
            'name' => $request->name,
            'slug' => $slug,
            'season_label' => $request->season_label,
            'description' => $request->description,
            'banner' => $request->banner,
            'starts_at' => $request->starts_at ?: null,
            'ends_at' => $request->ends_at ?: null,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Collection has been updated successfully'))->success();
        return redirect()->route('collections.index');
    }

    public function destroy($id)
    {
        $collection = Collection::findOrFail($id);
        $collection->products()->detach();
        $collection->delete();

        flash(translate('Collection has been deleted successfully'))->success();
        return redirect()->route('collections.index');
    }
}

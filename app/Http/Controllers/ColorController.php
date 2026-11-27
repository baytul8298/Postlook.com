<?php

namespace App\Http\Controllers;

use App\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index(Request $request)
    {
        $sort_search = $request->search;
        $query = Color::orderBy('id', 'desc');
        if ($sort_search) {
            $query->where('name', 'like', '%' . $sort_search . '%')
                  ->orWhere('code', 'like', '%' . $sort_search . '%');
        }
        $colors = $query->paginate(20);
        return view('backend.product.colors.index', compact('colors', 'sort_search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:30',
            'code' => 'required|string|max:10',
        ]);

        Color::create([
            'name' => $request->name,
            'code' => str_starts_with($request->code, '#') ? $request->code : '#' . $request->code,
        ]);

        flash(translate('Color has been inserted successfully'))->success();
        return redirect()->route('colors.index');
    }

    public function edit($id)
    {
        $color = Color::findOrFail($id);
        return view('backend.product.colors.edit', compact('color'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:30',
            'code' => 'required|string|max:10',
        ]);

        $color = Color::findOrFail($id);
        $color->update([
            'name' => $request->name,
            'code' => str_starts_with($request->code, '#') ? $request->code : '#' . $request->code,
        ]);

        flash(translate('Color has been updated successfully'))->success();
        return redirect()->route('colors.index');
    }

    public function destroy($id)
    {
        Color::findOrFail($id)->delete();
        flash(translate('Color has been deleted successfully'))->success();
        return redirect()->route('colors.index');
    }
}

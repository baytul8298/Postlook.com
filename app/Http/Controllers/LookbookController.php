<?php

namespace App\Http\Controllers;

use App\Lookbook;
use App\LookbookHotspot;
use App\Product;
use Illuminate\Http\Request;

class LookbookController extends Controller
{
    public function index()
    {
        $lookbooks = Lookbook::withCount('hotspots')->orderBy('sort_order')->orderBy('id', 'desc')->paginate(15);
        return view('backend.website_settings.lookbooks.index', compact('lookbooks'));
    }

    public function create()
    {
        $products = Product::where('published', 1)->orderBy('name')->get(['id', 'name']);
        return view('backend.website_settings.lookbooks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'image' => 'required',
        ]);

        $lookbook = Lookbook::create([
            'eyebrow_text' => $request->eyebrow_text,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $request->image,
            'quote_text' => $request->quote_text,
            'quote_author' => $request->quote_author,
            'hint_text' => $request->hint_text ?: 'Hover or click hotspots to inspect individual garments',
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => (int) ($request->sort_order ?? 0),
        ]);

        $this->syncHotspots($lookbook, $request);

        flash(translate('Lookbook has been created successfully'))->success();
        return redirect()->route('lookbooks.index');
    }

    public function edit($id)
    {
        $lookbook = Lookbook::with('hotspots')->findOrFail($id);
        $products = Product::where('published', 1)->orderBy('name')->get(['id', 'name']);
        return view('backend.website_settings.lookbooks.edit', compact('lookbook', 'products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'image' => 'required',
        ]);

        $lookbook = Lookbook::findOrFail($id);
        $lookbook->update([
            'eyebrow_text' => $request->eyebrow_text,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $request->image,
            'quote_text' => $request->quote_text,
            'quote_author' => $request->quote_author,
            'hint_text' => $request->hint_text ?: 'Hover or click hotspots to inspect individual garments',
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => (int) ($request->sort_order ?? 0),
        ]);

        $this->syncHotspots($lookbook, $request);

        flash(translate('Lookbook has been updated successfully'))->success();
        return redirect()->route('lookbooks.index');
    }

    public function destroy($id)
    {
        $lookbook = Lookbook::findOrFail($id);
        LookbookHotspot::where('lookbook_id', $lookbook->id)->delete();
        $lookbook->delete();

        flash(translate('Lookbook has been deleted successfully'))->success();
        return redirect()->route('lookbooks.index');
    }

    private function syncHotspots(Lookbook $lookbook, Request $request): void
    {
        LookbookHotspot::where('lookbook_id', $lookbook->id)->delete();

        $productIds = $request->input('hotspot_product_id', []);
        $numbers = $request->input('hotspot_number', []);
        $xPercents = $request->input('hotspot_x', []);
        $yPercents = $request->input('hotspot_y', []);
        $labels = $request->input('hotspot_label', []);

        foreach ($productIds as $idx => $productId) {
            if (empty($productId)) {
                continue;
            }
            LookbookHotspot::create([
                'lookbook_id' => $lookbook->id,
                'product_id' => (int) $productId,
                'hotspot_number' => (int) ($numbers[$idx] ?? ($idx + 1)),
                'x_percent' => (float) ($xPercents[$idx] ?? 50),
                'y_percent' => (float) ($yPercents[$idx] ?? 50),
                'custom_label' => $labels[$idx] ?? null,
            ]);
        }
    }
}

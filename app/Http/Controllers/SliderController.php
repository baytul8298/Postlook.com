<?php

namespace App\Http\Controllers;

use App\Product;
use App\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('sort_order', 'asc')->orderBy('id', 'desc')->paginate(15);
        return view('backend.website_settings.hero_sliders.index', compact('sliders'));
    }

    public function create()
    {
        $products = Product::where('published', 1)->orderBy('name')->get(['id', 'name']);
        return view('backend.website_settings.hero_sliders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'photo' => 'required',
        ]);

        Slider::create([
            'eyebrow_text' => $request->eyebrow_text,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge_text' => $request->badge_text,
            'photo' => $request->photo,
            'link' => $request->cta_primary_url,
            'cta_primary_text' => $request->cta_primary_text,
            'cta_primary_url' => $request->cta_primary_url,
            'cta_secondary_text' => $request->cta_secondary_text,
            'cta_secondary_url' => $request->cta_secondary_url,
            'featured_product_id' => $request->featured_product_id ?: null,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'published' => $request->has('published') ? 1 : 0,
        ]);

        flash(translate('Hero Slider has been inserted successfully'))->success();
        return redirect()->route('sliders.index');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        $products = Product::where('published', 1)->orderBy('name')->get(['id', 'name']);
        return view('backend.website_settings.hero_sliders.edit', compact('slider', 'products'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        if ($request->ajax() && $request->has('status') && !$request->has('title')) {
            $slider->published = $request->status ? 1 : 0;
            return $slider->save() ? '1' : '0';
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'photo' => 'required',
        ]);

        $slider->update([
            'eyebrow_text' => $request->eyebrow_text,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge_text' => $request->badge_text,
            'photo' => $request->photo,
            'link' => $request->cta_primary_url,
            'cta_primary_text' => $request->cta_primary_text,
            'cta_primary_url' => $request->cta_primary_url,
            'cta_secondary_text' => $request->cta_secondary_text,
            'cta_secondary_url' => $request->cta_secondary_url,
            'featured_product_id' => $request->featured_product_id ?: null,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'published' => $request->has('published') ? 1 : 0,
        ]);

        flash(translate('Hero Slider has been updated successfully'))->success();
        return redirect()->route('sliders.index');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->delete();

        flash(translate('Hero Slider has been deleted successfully'))->success();
        return redirect()->route('sliders.index');
    }
}

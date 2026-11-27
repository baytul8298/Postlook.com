<?php

namespace App\Http\Controllers;

use App\PressMention;
use Illuminate\Http\Request;

class PressMentionController extends Controller
{
    public function index()
    {
        $mentions = PressMention::orderBy('sort_order')->orderBy('id')->paginate(15);
        return view('backend.website_settings.press_mentions.index', compact('mentions'));
    }

    public function create()
    {
        return view('backend.website_settings.press_mentions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'publication_name' => 'required|string|max:100',
        ]);

        PressMention::create([
            'publication_name' => $request->publication_name,
            'logo' => $request->logo,
            'quote' => $request->quote,
            'article_url' => $request->article_url,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Press Mention has been created successfully'))->success();
        return redirect()->route('press_mentions.index');
    }

    public function edit($id)
    {
        $mention = PressMention::findOrFail($id);
        return view('backend.website_settings.press_mentions.edit', compact('mention'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'publication_name' => 'required|string|max:100',
        ]);

        $mention = PressMention::findOrFail($id);
        $mention->update([
            'publication_name' => $request->publication_name,
            'logo' => $request->logo,
            'quote' => $request->quote,
            'article_url' => $request->article_url,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        flash(translate('Press Mention has been updated successfully'))->success();
        return redirect()->route('press_mentions.index');
    }

    public function destroy($id)
    {
        PressMention::findOrFail($id)->delete();
        flash(translate('Press Mention has been deleted successfully'))->success();
        return redirect()->route('press_mentions.index');
    }
}

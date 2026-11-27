<?php

namespace App\Http\Controllers;

use App\SizeGuide;
use Illuminate\Http\Request;

class SizeGuideController extends Controller
{
    public function index()
    {
        $size_guides = SizeGuide::orderBy('id', 'desc')->paginate(15);
        return view('backend.product.size_guides.index', compact('size_guides'));
    }

    public function create()
    {
        return view('backend.product.size_guides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'unit' => 'required|string|max:10',
            'columns_text' => 'required|string',
            'rows_text' => 'required|string',
        ]);

        [$columns, $rows] = $this->parseMatrix($request->columns_text, $request->rows_text);

        SizeGuide::create([
            'name' => $request->name,
            'unit' => $request->unit,
            'columns_json' => $columns,
            'rows_json' => $rows,
            'fit_note' => $request->fit_note,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        flash(translate('Size Guide has been created successfully'))->success();
        return redirect()->route('size_guides.index');
    }

    public function edit($id)
    {
        $size_guide = SizeGuide::findOrFail($id);
        return view('backend.product.size_guides.edit', compact('size_guide'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'unit' => 'required|string|max:10',
            'columns_text' => 'required|string',
            'rows_text' => 'required|string',
        ]);

        $size_guide = SizeGuide::findOrFail($id);
        [$columns, $rows] = $this->parseMatrix($request->columns_text, $request->rows_text);

        $size_guide->update([
            'name' => $request->name,
            'unit' => $request->unit,
            'columns_json' => $columns,
            'rows_json' => $rows,
            'fit_note' => $request->fit_note,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        flash(translate('Size Guide has been updated successfully'))->success();
        return redirect()->route('size_guides.index');
    }

    public function destroy($id)
    {
        $size_guide = SizeGuide::findOrFail($id);
        $size_guide->delete();

        flash(translate('Size Guide has been deleted successfully'))->success();
        return redirect()->route('size_guides.index');
    }

    /**
     * Parse comma-separated headers and newline-separated CSV rows into JSON arrays.
     */
    private function parseMatrix(string $columnsText, string $rowsText): array
    {
        $columns = array_values(array_filter(array_map('trim', explode(',', $columnsText)), fn ($v) => $v !== ''));
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($rowsText)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $rows[] = array_map('trim', explode(',', $line));
        }

        return [$columns, $rows];
    }
}

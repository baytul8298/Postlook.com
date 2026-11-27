<?php

namespace App\Http\Controllers;

use App\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('id', 'desc')->paginate(15);
        return view('backend.product.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('backend.product.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:160',
        ]);

        Supplier::create([
            'name' => $request->name,
            'type' => $request->type,
            'country_code' => strtoupper((string) $request->country_code) ?: null,
            'region' => $request->region,
            'certification' => $request->certification,
            'website' => $request->website,
        ]);

        flash(translate('Supplier has been created successfully'))->success();
        return redirect()->route('suppliers.index');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('backend.product.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:160',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'name' => $request->name,
            'type' => $request->type,
            'country_code' => strtoupper((string) $request->country_code) ?: null,
            'region' => $request->region,
            'certification' => $request->certification,
            'website' => $request->website,
        ]);

        flash(translate('Supplier has been updated successfully'))->success();
        return redirect()->route('suppliers.index');
    }

    public function destroy($id)
    {
        Supplier::findOrFail($id)->delete();
        flash(translate('Supplier has been deleted successfully'))->success();
        return redirect()->route('suppliers.index');
    }
}

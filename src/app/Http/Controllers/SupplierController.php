<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use App\Models\Supplier;
use App\Rules\CnpjRule;


class SupplierController extends Controller
{
    public function index()
    {
        return Inertia::render('Suppliers/Index', [
            'suppliers' => Supplier::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'cnpj' => ['required', 'unique:suppliers', new CnpjRule],
            'cep' => 'required',
            'address' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        Supplier::create($request->all());

        return redirect()->back()->with('success', 'Fornecedor criado');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required',
            'cnpj' => ['required', Rule::unique('suppliers')->ignore($supplier->id), new CnpjRule],
            'cep' => 'required',
            'address' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier->update($request->all());

        return redirect()->back()->with('success', 'Fornecedor atualizado');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->back()->with('success', 'Fornecedor removido');
    }
}

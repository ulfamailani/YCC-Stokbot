<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('suppliers.index', ['suppliers' => Supplier::withCount('products')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $s = Supplier::create($this->validated($request));
        ActivityLog::record('Tambah supplier', $s->name);

        return back()->with('ok', 'Supplier ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validated($request));
        ActivityLog::record('Ubah supplier', $supplier->name);

        return back()->with('ok', 'Supplier diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $name = $supplier->name;
        $supplier->delete();
        ActivityLog::record('Hapus supplier', $name);

        return back()->with('ok', "Supplier {$name} dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:120', 'phone' => 'nullable|string|max:30', 'email' => 'nullable|email|max:120', 'address' => 'nullable|string|max:200']);
    }
}

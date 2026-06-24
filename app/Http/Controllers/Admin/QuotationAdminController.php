<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;

class QuotationAdminController extends Controller
{
    public function index()
    {
        $quotations = Quotation::latest()->paginate(20);

        return view('admin.quotations.index', compact('quotations'));
    }

    public function show(Quotation $quotation)
    {
        return view('admin.quotations.show', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewing,quoted,accepted,declined',
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        $quotation->update($validated);

        return back()->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation deleted.');
    }
}

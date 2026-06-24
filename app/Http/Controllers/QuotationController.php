<?php

namespace App\Http\Controllers;

use App\Mail\QuotationReceived;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class QuotationController extends Controller
{
    public function create()
    {
        return view('pages.quotation');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'boat_type' => 'required|string|max:255',
            'material' => 'required|in:fiberglass,wooden',
            'length' => 'nullable|string|max:50',
            'width' => 'nullable|string|max:50',
            'passenger_capacity' => 'nullable|string|max:50',
            'engine_requirements' => 'nullable|string|max:1000',
            'intended_use' => 'nullable|string|max:255',
            'budget' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,dwg',
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachments[] = $file->store('quotations', 'public');
            }
        }

        $quotation = Quotation::create([
            ...$validated,
            'attachments' => $attachments,
        ]);

        Mail::to(config('mail.admin_email', env('ADMIN_EMAIL')))->send(new QuotationReceived($quotation));

        return redirect()->route('quotation.track', $quotation->reference)
            ->with('success', __('messages.quotation_success'));
    }

    public function track(?string $reference = null)
    {
        $quotation = null;
        if ($reference) {
            $quotation = Quotation::where('reference', $reference)->first();
        }

        return view('pages.quotation-track', compact('quotation', 'reference'));
    }

    public function trackSearch(Request $request)
    {
        $request->validate(['reference' => 'required|string']);

        return redirect()->route('quotation.track', $request->reference);
    }
}

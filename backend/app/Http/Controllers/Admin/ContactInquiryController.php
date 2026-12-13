<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(ContactInquiry::statuses()))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $inquiries = ContactInquiry::query()
            ->search($filters['q'] ?? null)
            ->status($filters['status'] ?? null)
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = ContactInquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'filters' => $filters,
            'statuses' => ContactInquiry::statuses(),
            'counts' => $counts,
        ]);
    }

    public function show(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statuses' => ContactInquiry::statuses(),
        ]);
    }

    public function update(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ContactInquiry::statuses()))],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        if ($data['status'] !== $inquiry->status) {
            $data['status_changed_at'] = now();
        }

        $inquiry->update($data);

        return back()->with('success', 'Inquiry updated.');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted.');
    }
}

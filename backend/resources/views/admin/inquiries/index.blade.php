@extends('layouts.admin')
@section('title', 'Contact Inquiries')
@section('content')
<div class="mb-4 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.inquiries.index', array_filter(['q' => $filters['q'] ?? null])) }}"
       class="rounded-full px-3 py-1 {{ empty($filters['status']) ? 'bg-brand-600 text-white' : 'bg-white border border-slate-200' }}">All ({{ $counts->sum() }})</a>
    @foreach($statuses as $key => $label)
        <a href="{{ route('admin.inquiries.index', array_filter(['status' => $key, 'q' => $filters['q'] ?? null])) }}"
           class="rounded-full px-3 py-1 {{ ($filters['status'] ?? null) === $key ? 'bg-brand-600 text-white' : 'bg-white border border-slate-200' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
</div>

<form method="GET" class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, phone, email, subject…" class="rounded-lg border-slate-300 text-sm md:col-span-2" aria-label="Search">
    <select name="status" class="rounded-lg border-slate-300 text-sm" aria-label="Status">
        <option value="">Any status</option>
        @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected(($filters['status'] ?? null) === $key)>{{ $label }}</option>@endforeach
    </select>
    <div class="flex gap-2 md:col-span-2">
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="w-full rounded-lg border-slate-300 text-sm" aria-label="From date">
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="w-full rounded-lg border-slate-300 text-sm" aria-label="To date">
        <x-admin.button>Filter</x-admin.button>
    </div>
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    @if($inquiries->isEmpty())
        <p class="p-6 text-sm text-slate-500">No inquiries found.</p>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Contact</th><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Received</th><th class="px-4 py-3"><span class="sr-only">Actions</span></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @foreach($inquiries as $inquiry)
                <tr class="{{ $inquiry->status === 'new' ? 'bg-accent-50/40' : '' }} hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium {{ $inquiry->status === 'new' ? 'font-bold' : '' }}">{{ $inquiry->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $inquiry->phone }}@if($inquiry->email)<br><span class="text-xs text-slate-500">{{ $inquiry->email }}</span>@endif</td>
                    <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($inquiry->subject, 50) }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge :status="$inquiry->status" /></td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-500" title="{{ $inquiry->created_at }}">{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-semibold text-brand-700 hover:underline">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
<div class="mt-6">{{ $inquiries->links() }}</div>
@endsection

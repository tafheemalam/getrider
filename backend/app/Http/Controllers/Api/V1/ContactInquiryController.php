<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\NewContactInquiry;
use App\Models\ContactInquiry;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactInquiryController extends Controller
{
    /** POST /api/v1/contact */
    public function store(StoreContactInquiryRequest $request): JsonResponse
    {
        $message = SiteSetting::get('contact_success_message');

        // Bots fill the hidden honeypot field: answer as usual, store nothing.
        if (filled($request->input('website'))) {
            return response()->json(['message' => $message], 201);
        }

        $inquiry = ContactInquiry::create([
            ...$request->safe()->only(['name', 'phone', 'email', 'subject', 'message']),
            'status' => ContactInquiry::STATUS_NEW,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        $this->notifyOwner($inquiry);

        return response()->json(['message' => $message], 201);
    }

    private function notifyOwner(ContactInquiry $inquiry): void
    {
        $to = SiteSetting::get('inquiry_notify_email');

        if (! SiteSetting::bool('inquiry_notify_enabled') || blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new NewContactInquiry($inquiry));
        } catch (Throwable $e) {
            // The inquiry is saved either way; a mail failure must not fail the request.
            report($e);
        }
    }
}

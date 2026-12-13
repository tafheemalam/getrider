<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\SiteContent;
use Illuminate\Http\JsonResponse;

class SiteController extends Controller
{
    /** GET /api/v1/site — everything the one-page website renders. */
    public function show(SiteContent $content): JsonResponse
    {
        if ($content->isInMaintenance()) {
            return response()->json([
                'maintenance' => true,
                'message' => SiteSetting::get('maintenance_message'),
            ], 503);
        }

        return response()->json(['data' => $content->payload()])
            ->setPublic()->setMaxAge(60);
    }
}

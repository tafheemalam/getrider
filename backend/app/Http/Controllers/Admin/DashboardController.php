<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $byStatus = ContactInquiry::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => [
                'inquiries' => $byStatus->sum(),
                'new' => (int) ($byStatus['new'] ?? 0),
                'contacted' => (int) ($byStatus['contacted'] ?? 0),
                'resolved' => (int) ($byStatus['resolved'] ?? 0),
                'services' => Service::count(),
                'active_services' => Service::active()->count(),
                'testimonials' => Testimonial::count(),
                'active_testimonials' => Testimonial::active()->count(),
            ],
            'recent' => ContactInquiry::latest()->limit(8)->get(),
            'maintenance' => SiteSetting::bool('maintenance_mode'),
        ]);
    }
}

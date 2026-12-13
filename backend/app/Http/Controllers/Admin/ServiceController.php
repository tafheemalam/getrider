<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader) {}

    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_active' => true, 'sort_order' => (Service::max('sort_order') ?? 0) + 1, 'button_label' => 'Book Now']),
            'icons' => config('getrider.icons'),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $data = collect($request->validated())->except(['image', 'remove_image'])->all();

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->store($request->file('image'), 'services');
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service added.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service, 'icons' => config('getrider.icons')]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $data = collect($request->validated())->except(['image', 'remove_image'])->all();

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->replace($request->file('image'), $service->image, 'services');
        } elseif ($request->boolean('remove_image')) {
            $this->uploader->delete($service->image);
            $data['image'] = null;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', "“{$service->title}” updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->uploader->delete($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', "“{$service->title}” deleted.");
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        return back()->with('success', "“{$service->title}” is now ".($service->is_active ? 'active' : 'hidden').'.');
    }

    /** Move a service one position up or down. */
    public function move(Request $request, Service $service): RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];

        DB::transaction(function () use ($service, $direction) {
            $ordered = Service::ordered()->lockForUpdate()->get()->values();
            $index = $ordered->search(fn ($s) => $s->is($service));
            $swapWith = $direction === 'up' ? $index - 1 : $index + 1;

            if ($index === false || ! isset($ordered[$swapWith])) {
                return;
            }

            $ids = $ordered->pluck('id')->all();
            [$ids[$index], $ids[$swapWith]] = [$ids[$swapWith], $ids[$index]];

            foreach ($ids as $position => $id) {
                Service::whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        \App\Services\SiteContent::flush(); // bulk update() skips model events

        return back();
    }
}

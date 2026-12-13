<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(private readonly ImageUploader $uploader) {}

    public function index(): View
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::ordered()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_active' => true, 'rating' => 5])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = collect($request->validated())->except(['photo', 'remove_photo'])->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploader->store($request->file('photo'), 'testimonials');
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = collect($request->validated())->except(['photo', 'remove_photo'])->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploader->replace($request->file('photo'), $testimonial->photo, 'testimonials');
        } elseif ($request->boolean('remove_photo')) {
            $this->uploader->delete($testimonial->photo);
            $data['photo'] = null;
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->uploader->delete($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        return back()->with('success', 'Testimonial is now '.($testimonial->is_active ? 'visible' : 'hidden').' on the website.');
    }
}

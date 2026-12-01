<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Testimonial;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()->with('project')->orderBy('sort_order')->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial([
                'is_active' => true,
                'rating' => 5,
                'sort_order' => (Testimonial::max('sort_order') ?? 0) + 1,
            ]),
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $this->validateTestimonial($request);
        $validated['image'] = ImageUpload::store($request->file('image_file'), 'testimonials', 'client');
        $validated['is_active'] = $request->boolean('is_active');

        Testimonial::create($validated);

        return $this->adminRedirect($request, 'Testimonial created successfully.', 'admin.testimonials.index');
    }

    public function show(Testimonial $testimonial): View
    {
        $testimonial->load('project');

        return view('admin.testimonials.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse|JsonResponse
    {
        $validated = $this->validateTestimonial($request);

        if ($request->hasFile('image_file')) {
            ImageUpload::delete($testimonial->image);
            $validated['image'] = ImageUpload::store($request->file('image_file'), 'testimonials', 'client');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $testimonial->update($validated);

        return $this->adminRedirect($request, 'Testimonial updated successfully.', 'admin.testimonials.index');
    }

    public function toggle(Request $request, Testimonial $testimonial): RedirectResponse|JsonResponse
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        return $this->adminRedirect($request, 'Testimonial status updated.', 'admin.testimonials.index');
    }

    public function destroy(Request $request, Testimonial $testimonial): RedirectResponse|JsonResponse
    {
        ImageUpload::delete($testimonial->image);
        $testimonial->delete();

        return $this->adminRedirect($request, 'Testimonial deleted successfully.', 'admin.testimonials.index');
    }

    private function validateTestimonial(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}

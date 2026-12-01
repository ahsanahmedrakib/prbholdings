<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LifeImage;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LifeImageController extends Controller
{
    public function index(): View
    {
        $images = LifeImage::query()->orderBy('sort_order')->orderBy('id')->paginate(24);

        return view('admin.life-images.index', compact('images'));
    }

    public function create(): View
    {
        return view('admin.life-images.form', [
            'image' => new LifeImage([
                'is_active' => true,
                'sort_order' => (LifeImage::max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'images' => ['required', 'array'],
            'images.*' => ['image', 'max:6144'],
        ]);

        $sort = $validated['sort_order'] ?? ((LifeImage::max('sort_order') ?? 0) + 1);

        foreach ($request->file('images', []) as $file) {
            LifeImage::create([
                'caption' => $validated['caption'] ?? null,
                'image' => ImageUpload::store($file, 'office', 'life'),
                'sort_order' => $sort++,
                'is_active' => true,
            ]);
        }

        return $this->adminRedirect($request, 'Life at PRB images uploaded successfully.', 'admin.life-images.index');
    }

    public function edit(LifeImage $lifeImage): View
    {
        return view('admin.life-images.form', ['image' => $lifeImage]);
    }

    public function update(Request $request, LifeImage $lifeImage): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:6144'],
        ]);

        if ($request->hasFile('image_file')) {
            ImageUpload::delete($lifeImage->image);
            $validated['image'] = ImageUpload::store($request->file('image_file'), 'office', 'life');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $lifeImage->update($validated);

        return $this->adminRedirect($request, 'Life at PRB image updated successfully.', 'admin.life-images.index');
    }

    public function show(LifeImage $lifeImage): View
    {
        return view('admin.life-images.show', compact('lifeImage'));
    }

    public function toggle(Request $request, LifeImage $lifeImage): RedirectResponse|JsonResponse
    {
        $lifeImage->update(['is_active' => ! $lifeImage->is_active]);

        return $this->adminRedirect($request, 'Life at PRB image status updated.', 'admin.life-images.index');
    }

    public function destroy(Request $request, LifeImage $lifeImage): RedirectResponse|JsonResponse
    {
        ImageUpload::delete($lifeImage->image);
        $lifeImage->delete();

        return $this->adminRedirect($request, 'Life at PRB image deleted successfully.', 'admin.life-images.index');
    }
}

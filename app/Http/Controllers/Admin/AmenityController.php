<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmenityController extends Controller
{
    public const ICONS = ['shield', 'car', 'bolt', 'users', 'leaf', 'map', 'tools', 'sun', 'sparkles', 'building'];

    public function index(): View
    {
        $amenities = Amenity::query()->orderBy('sort_order')->paginate(20);

        return view('admin.amenities.index', compact('amenities'));
    }

    public function create(): View
    {
        return view('admin.amenities.form', [
            'amenity' => new Amenity([
                'icon' => 'sparkles',
                'is_active' => true,
                'sort_order' => (Amenity::max('sort_order') ?? 0) + 1,
            ]),
            'icons' => self::ICONS,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $this->validateAmenity($request);
        $validated['is_active'] = $request->boolean('is_active');

        Amenity::create($validated);

        return $this->adminRedirect($request, 'Amenity created successfully.', 'admin.amenities.index');
    }

    public function show(Amenity $amenity): View
    {
        return view('admin.amenities.show', compact('amenity'));
    }

    public function edit(Amenity $amenity): View
    {
        return view('admin.amenities.form', [
            'amenity' => $amenity,
            'icons' => self::ICONS,
        ]);
    }

    public function update(Request $request, Amenity $amenity): RedirectResponse|JsonResponse
    {
        $validated = $this->validateAmenity($request);
        $validated['is_active'] = $request->boolean('is_active');

        $amenity->update($validated);

        return $this->adminRedirect($request, 'Amenity updated successfully.', 'admin.amenities.index');
    }

    public function toggle(Request $request, Amenity $amenity): RedirectResponse|JsonResponse
    {
        $amenity->update(['is_active' => ! $amenity->is_active]);

        return $this->adminRedirect($request, 'Amenity status updated.', 'admin.amenities.index');
    }

    public function destroy(Request $request, Amenity $amenity): RedirectResponse|JsonResponse
    {
        $amenity->delete();

        return $this->adminRedirect($request, 'Amenity deleted successfully.', 'admin.amenities.index');
    }

    private function validateAmenity(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'icon' => ['required', 'in:'.implode(',', self::ICONS)],
            'description' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}

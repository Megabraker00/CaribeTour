<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Type;

class ServiceController extends Controller
{
    public function index()
    {
        return view('servicios');
    }

    public function show(string $servicio)
    {
        $service = Product::query()
            ->with(['type', 'category.parentCategory'])
            ->where('slug', $servicio)
            ->first();

        if ($service === null || $service->type?->slug === Type::TOUR) {
            abort(404);
        }

        if ($service->type?->slug === Type::EXCURSION) {
            if (!Product::query()->whereKey($service->id)->publicVisibleExcursion()->exists()) {
                return view('unavailable');
            }

            $href = $service->publicHref();
            abort_if($href === null, 404);

            return redirect()->to($href, 301);
        }

        $visible = Product::query()
            ->whereKey($service->id)
            ->publicVisibleService()
            ->exists();

        if (!$visible) {
            return view('unavailable');
        }

        $service->load(['images', 'metaData']);

        return view('servicios.show', compact('service'));
    }
}

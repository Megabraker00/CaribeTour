<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\PublicCatalogCache;
use App\Support\StructuredData;
use App\Support\TourSearch;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function countryIndex()
    {
        [$categories, $prices] = PublicCatalogCache::remember('destinations', function () {
            $parentCategories = Category::query()
                ->whereNull('parent_id')
                ->publiclyAvailable()
                ->whereHas('subCategories.products', function ($products) {
                    $products->publicVisibleBookable();
                })
                ->with(['images'])
                ->get();

            return [
                $parentCategories,
                $this->formattedLowestPrices($parentCategories->pluck('id'), true),
            ];
        });

        return view('destination.destinos', [
            'categories' => $categories,
            'prices' => $prices,
        ]);
    }

    public function countryShow(string $country)
    {
        $parentCategory = Category::query()
            ->where('slug', $country)
            ->whereNull('parent_id')
            ->with(['images', 'metaData'])
            ->first();

        if (!$parentCategory) {
            abort(404);
        }

        if (!$parentCategory->isPubliclyAvailable()) {
            return view('unavailable');
        }

        $page = PublicCatalogCache::remember('country.'.$parentCategory->id, function () use ($parentCategory) {
            $subCategories = $parentCategory
                ->subCategories()
                ->publiclyAvailable()
                ->whereHas('products', function ($q) {
                    $q->publicVisibleBookable();
                })
                ->with(['images'])
                ->orderBy('name')
                ->get();

            return [
                'subCategories' => $subCategories,
                'prices' => $this->formattedLowestPrices($subCategories->pluck('id')),
                'metaDescription' => $this->publishedDescription(
                    $parentCategory,
                    'Tours, excursiones y provincias en '.$parentCategory->name.'. Compara salidas y el precio por persona.'
                ),
                'ogImage' => $this->openGraphImage(
                    $parentCategory,
                    $this->firstPublicTour($subCategories->pluck('id'))
                ),
            ];
        });

        return view('destination.pais', [
            'category' => $parentCategory,
            'subCategories' => $page['subCategories'],
            'prices' => $page['prices'],
            'metaDescription' => $page['metaDescription'],
            'ogImage' => $page['ogImage'],
        ]);
    }

    public function provinceShow(string $country, string $province)
    {
        $parentCategory = Category::query()
            ->where('slug', $country)
            ->whereNull('parent_id')
            ->first();

        if (!$parentCategory) {
            abort(404);
        }

        if (!$parentCategory->isPubliclyAvailable()) {
            return view('unavailable');
        }

        $subCategory = Category::query()
            ->with(['parentCategory', 'metaData', 'images'])
            ->where('slug', $province)
            ->where('parent_id', $parentCategory->id)
            ->first();

        if (!$subCategory) {
            abort(404);
        }

        if (!$subCategory->isPubliclyAvailable()) {
            return view('unavailable');
        }

        $pageNumber = request()->query('page', 1);
        $pageNumber = is_numeric($pageNumber) ? max(1, (int) $pageNumber) : 1;

        $page = PublicCatalogCache::remember('province.'.$subCategory->id.'.page.'.$pageNumber, function () use ($subCategory, $parentCategory) {
            $tours = $subCategory->products()
                ->publicVisibleBookable()
                ->with(['images', 'type', 'category.parentCategory'])
                ->orderBy('name')
                ->paginate(4);

            return [
                'tours' => $tours,
                'categories_search' => Category::query()->publiclyAvailable()->whereNotNull('parent_id')->get(),
                'metaDescription' => $this->publishedDescription(
                    $subCategory,
                    'Tours y excursiones en '.$subCategory->name.', '.$parentCategory->name.'. Consulta fechas y el precio por persona.'
                ),
                'ogImage' => $this->openGraphImage($subCategory, $tours->first()),
            ];
        });

        view()->share('categories', $page['categories_search']);

        return view('destination.provincia', [
            'countrySlug' => $country,
            'province' => $subCategory,
            'tours' => $page['tours'],
            'metaDescription' => $page['metaDescription'],
            'ogImage' => $page['ogImage'],
        ]);
    }

    public function tourShow(string $country, string $province, string $tour)
    {
        $parentCategory = Category::query()
            ->where('slug', $country)
            ->whereNull('parent_id')
            ->first();

        if (!$parentCategory) {
            abort(404);
        }

        if (!$parentCategory->isPubliclyAvailable()) {
            return view('unavailable');
        }

        $subCategory = Category::query()
            ->where('slug', $province)
            ->where('parent_id', $parentCategory->id)
            ->first();

        if (!$subCategory) {
            abort(404);
        }

        if (!$subCategory->isPubliclyAvailable()) {
            return view('unavailable');
        }

        $tourModel = Product::query()
            ->where('slug', $tour)
            ->where('category_id', $subCategory->id)
            ->with(['metaData', 'images', 'type'])
            ->with(['itineraries' => function ($query) {
                $query->where('available_stock', '>', 0)
                    ->withBookableDeparture()
                    ->with(['segments' => function ($q) {
                        $q->orderBy('sort_order', 'asc');
                    }]);
            }])
            ->first();

        if ($tourModel === null) {
            abort(404);
        }

        if (!Product::query()->whereKey($tourModel->id)->publicVisibleBookable()->exists()) {
            return view('unavailable');
        }

        $firstItinerary = $tourModel->cheapestItinerary();

        $price = $firstItinerary
            ? $firstItinerary->fullPrice()
            : null;

        $fallback = $tourModel->name.' en '.$subCategory->name.', '.$parentCategory->name.'.';
        if ($price !== null) {
            $fallback .= ' Desde '.number_format((float) $price, 2, ',', '.').' € por persona.';
        }

        $days = $firstItinerary?->days;
        $nights = $firstItinerary?->nights;

        $firstSeg = $firstItinerary?->firstSegment();
        $lastSeg = $firstItinerary?->lastSegment();
        $departure = $firstSeg?->departure_date;
        $return = $lastSeg?->departure_date;


        //$price = number_format($firstDate->price + $firstDate->taxes, 2, ',', '.');

        //$price = number_format($firstDate->price + $firstDate->taxes, 2, ',', '.');
        return view('destination.tour', [
            'tour' => $tourModel,
            'firstDate' => $firstItinerary,
            'tourDeparture' => $departure,
            'tourReturn' => $return,
            'days' => $days,
            'nights' => $nights,
            'price' => $price,
            'countrySlug' => $country,
            'provinceSlug' => $province,
            'metaDescription' => $this->publishedDescription($tourModel, $fallback),
            'relatedProducts' => $tourModel->relatedProducts(),
        ]);
    }

    /**
     * @param  iterable<int|string>  $categoryIds
     * @return array<int, string>
     */
    private function formattedLowestPrices(iterable $categoryIds, bool $byParent = false): array
    {
        $formatted = [];

        foreach (Product::lowestAdvertisedPrices($categoryIds, $byParent) as $categoryId => $price) {
            $formatted[$categoryId] = number_format($price, 2, ',', '.');
        }

        return $formatted;
    }

    private function openGraphImage(Category $category, ?Product $fallbackTour): ?string
    {
        return StructuredData::categoryImageUrl($category)
            ?? ($fallbackTour ? StructuredData::productImageUrl($fallbackTour) : null);
    }

    /**
     * @param  iterable<int|string>  $provinceIds
     */
    private function firstPublicTour(iterable $provinceIds): ?Product
    {
        $ids = collect($provinceIds)->filter()->values();
        if ($ids->isEmpty()) {
            return null;
        }

        return Product::query()
            ->publicVisibleBookable()
            ->whereIn('category_id', $ids)
            ->with('images')
            ->orderBy('id')
            ->first();
    }

    private function publishedDescription(Category|Product $model, string $fallback): string
    {
        $plain = $model->plainMetaDescription();

        return $plain !== '' ? $plain : $fallback;
    }

    public function results(Request $request): View
    {
        $destination = TourSearch::province($request->query('destino'));
        $origin = TourSearch::terminal($request->query('origen'));
        $departure = TourSearch::date($request->query('salida'));

        $tours = TourSearch::products($destination, $origin, $departure)
            ->paginate(4)
            ->withQueryString();

        return view('destination.resultados', [
            'tours' => $tours,
            'destination' => $destination,
            'origin' => $origin,
            'departure' => $departure,
        ]);
    }
}

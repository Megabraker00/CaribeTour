<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Status;
use App\Models\Type;
use App\Support\PublicCatalogCache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __invoke()
    {
        $catalog = PublicCatalogCache::remember('home', function () {
            $cheapest = DB::table('itineraries')
                ->selectRaw('product_id, MIN(price + taxes) as total')
                ->groupBy('product_id');

            $featured_products = Product::query()
                ->with(['category.parentCategory'])
                ->joinSub($cheapest, 'cheapest', function ($join) {
                    $join->on('products.id', '=', 'cheapest.product_id');
                })
                ->whereHas('status', static fn ($status) => $status->where('slug', Status::PRODUCT_ACTIVE))
                ->inPublicCategory()
                ->whereHas('itineraries', function ($itineraries) {
                    $itineraries->withBookableDeparture();
                })
                ->orderBy('cheapest.total')
                ->select('products.*', 'cheapest.total')
                ->take(5)
                ->get();

            $tours = Product::query()
                ->publicVisibleTour()
                ->with(['category.parentCategory', 'mainImage'])
                ->take(8)
                ->get();

            $blog = Blog::query()
                ->with('images')
                ->whereStatusSlug(Status::BLOG_PUBLISHED)
                ->latest('created_at')
                ->latest('id')
                ->first();

            $featured_excursions = Product::with('category.parentCategory')
                ->whereHas('type', static fn ($type) => $type->where('slug', Type::EXCURSION))
                ->whereStatusSlug(Status::PRODUCT_ACTIVE)
                ->inPublicCategory()
                ->take(6)
                ->get();

            return [
                'featured_products' => $featured_products,
                'tours' => $tours,
                'blog' => $blog,
                'featured_excursions' => $featured_excursions,
                'categories_search' => Category::query()->publiclyAvailable()->whereNotNull('parent_id')->get(),
                'slides' => Slide::forHome(),
            ];
        });

        view()->share('categories', $catalog['categories_search']);

        return view('index', [
            'featured_products' => $catalog['featured_products'],
            'tours' => $catalog['tours'],
            'blog' => $catalog['blog'],
            'featured_excursions' => $catalog['featured_excursions'],
            'slides' => $catalog['slides'],
        ]);
    }
}

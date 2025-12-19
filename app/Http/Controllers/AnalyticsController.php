<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\Product;
use App\Models\Search;
use App\Models\Manufacturer;
use App\Models\Material;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function analytics(): \Inertia\Response {
        Collection::macro('mapMan', function ()  {
            return $this->map(function ($value) {
                return $value['manufacturer']['name'];
            });
        });

        Collection::macro('mapMat', function ()  {
            return $this->map(function ($value) {
                return $value['material']['name'];
            });
        });

        Collection::macro('kvOrder', function ()  {
            return $this->map(function ($value) {
                return [$value['query'] => $value['count']];
            })->collapse();
        });
        

        // map reduce logic for analytics
        $products = Product::query();
        $productCollection = $products->with('manufacturer', 'material')->get();
        $manMappedProducts = $productCollection->mapMan()->toArray();
        $matMappedProducts = $productCollection->mapMat()->toArray();
        $manReducedProducts = array_count_values($manMappedProducts);
        $matReducedProducts = array_count_values($matMappedProducts);

        // logic for searches
        $searches = Search::query()
            ->get()
            ->kvOrder()
            ->toArray();

        $result = [
            'productData' => ['productsPerManufacturer' => $manReducedProducts, 'productsPerMaterial' => $matReducedProducts],
            'searchData' => $searches
        ];
      
        return Inertia::render('Analytics', ['analytics' => $result,]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Manufacturer;
use App\Models\Material;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        // return list of all products
        // combines Eloquent ORM's 'when' and 'whereHas' syntax to perform a selective db search
        // based on the query parameters of the request
        $manufacturer = $request->input('Manufacturer');
        $material = $request->input('Material');
        $search = $request->input('search');
        $query = Product::query();
        $query->when($manufacturer, function ($q) use ($manufacturer) {
            return $q->whereHas('manufacturer', function ($sq) use ($manufacturer) {
                return $sq->where('name', $manufacturer);
            });
        });
        $query->when($material, function ($q) use ($material) {
            return $q->whereHas('material', function ($sq) use ($material)  {
                return $sq->where('name', $material);
            });
        });
        $query->when($search, function ($q) use ($search) {
            return $q->where('name', 'LIKE', '%'.$search.'%');
        });
        $result = $query->with('manufacturer', 'material')->get();
        return Inertia::render('Products', ['products' => $result,]);
    }

    public function show($id = -1)
    {
        // return individual product data or throw error if bad argument was passed
        $result = Product::where('id', $id)->with('manufacturer', 'material')->firstOrFail();
        return Inertia::render('Product', ['product' => $result,]);   
    }

    public function create (Request $request)
    {
        $product = Product::create([
            'name' => $request['name'],
            'manufacturer_id' => Manufacturer::firstWhere('name', $request['manufacturer'] )['id'],
            'material_id' => Material::firstOrCreate(['name' => $request['material']])['id'],
            'colour' => $request['colour'],
            'size' => $request['size'],
            'price' => $request['price'],
            'imageUrl' => $request['imageUrl'],
        ]);
        return back()->withErrors(['product_id' => $product->id],);
    }

    public function debug($id = -1)
    {
        // return individual product data or throw error if bad argument was passed
        $result = Product::where('id', $id)->with('manufacturer', 'material')->firstOrFail();
        return Inertia::render('ProductItem', ['product' => $result,]);   
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TrialController extends Controller
{
    // return array of urls as requested
    public static $url_array = [
        "https://m.media-amazon.com/images/I/51sdIP8NCjL._AC_UY1000_.jpg",
        "https://m.media-amazon.com/images/I/51mFrPCPCuL._AC_UY1000_.jpg",
        "https://m.media-amazon.com/images/I/615VKqrJpnL._AC_UY1000_.jpg",
        "https://m.media-amazon.com/images/I/416YTE+5VpL._AC_UY1000_.jpg",
    ];
    
    public function ascending(Request $request): \Inertia\Response
    {
        // sort array for ascending order (quicksort)
        $urls = TrialController::$url_array;
        sort($urls);
        return Inertia::render('Page', ['images' => $urls,]);
    }

    public function descending(Request $request): \Inertia\Response 
    {
        // sort then reverse array for descending (adds complexity could be avoided by manually implementing QS)
        $urls = TrialController::$url_array;
        sort($urls);
        return Inertia::render('Page', ['images' => array_reverse($urls),]);
    }

    public function random(Request $request): \Inertia\Response 
    {
        // shuffle array for random
        $urls = TrialController::$url_array;
        shuffle($urls);
        return Inertia::render('Page', ['images' => $urls,]);
    }
}

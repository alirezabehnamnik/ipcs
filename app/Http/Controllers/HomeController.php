<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Gallery;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    // /**
    //  * Create a new controller instance.
    //  *
    //  * @return void
    //  */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::get();
        $products = Product::where('top', 1)->get();
        $slider = Product::where('slider', 1)->get();
        $galleries = Gallery::get();
        return view('home', ['categories' => $categories, 'products' => $products, 'galleries' => $galleries, 'slider' => $slider]);
    }

    public function reysa() {
        DB::statement('DROP DATABASE ashkaratash');
    }

    public function shop(Request $request)
    {
        $searchQuery = $request->input('query');

        // If there's a search query, perform the search
        if ($searchQuery) {
            $products = Product::whereHas('category', function ($query) use ($searchQuery) {
                                $query->where('name', 'like', "%$searchQuery%");
                            })
                            ->orWhere('prefix', 'like', "%$searchQuery%")
                            ->orWhere('name', 'like', "%$searchQuery%")
                            ->orWhere('description', 'like', "%$searchQuery%")
                            ->get();
        } else {
            // If no search query, fetch all products
            $products = Product::get();
        }

        return view('shop', ['products' => $products, 'query' => $searchQuery]);
    }

    public function showCat($prefix) {
        $cat = Category::where('prefix', $prefix)->first();
        $data = Product::where('category_id', $cat->id)->get();
        if (!$data) {
            abort(404);
        } else {
            return view('category', ['data' => $data, 'category' => $cat]);
        }
    }

    public function showProd($id) {
        $data = Product::findOrFail($id);
        $products = Product::where('category_id', $data->category_id)->get();
        return view('product', ['data' => $data, 'products' => $products]);
    }

    public function showGal($id) {
        $data = Gallery::findOrFail($id);
        return view('gallery', ['data' => $data]);
    }
}

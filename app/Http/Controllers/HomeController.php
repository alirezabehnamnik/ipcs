<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Gallery;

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
        $products = Product::get();
        $galleries = Gallery::get();
        return view('home', ['categories' => $categories, 'products' => $products, 'galleries' => $galleries]);
    }

    public function showCat($prefix) {
        $data = Category::where('prefix', $prefix)->get();
        if (!$data) {
            abort(404);
        } else {
            abort(500);
        }
    }

    public function showProd($id) {
        $data = Product::findOrFail($id);
        $products = Product::where('category_id', $data->category_id)->get();
        return view('product', ['data' => $data, 'products' => $products]);
    }

    public function showGal($id) {
        $data = Gallery::findOrFail($id);
        abort(500);
    }
}

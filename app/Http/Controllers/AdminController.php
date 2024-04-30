<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Gallery;
use App\Models\Variable;

class AdminController extends Controller
{

    // Category
    public function categoryShow() {
        $data = Category::get();
        return view('admin.category.index', ['data' => $data]);
    }

    public function categoryAdd() {
        return view('admin.category.add');
    }

    public function categoryAddSave(Request $request) {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'prefix' => 'required|string|unique:categories',
            'image' => 'required|image|mimes:png|max:2048', // Ensure it's an image and it's a PNG file with a maximum size of 2MB
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            // Store file in 'resources/images/cat' directory
            Storage::putFileAs('images/cat', $image, $imageName);
        }

        try {
        // Create new category
            $category = Category::create([
                'name' => $request->name,
                'prefix' => $request->prefix,
                'image' => $imageName, // Assuming $imageName is already defined
            ]);
        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) { // MySQL error code for duplicate entry
                return redirect()->back()->with('error', 'کد نباید تکراری باشد!')->withInput();
            }
        }
        // Redirect back or to a specific route
        return redirect()->back()->with('success', 'دسته بندی با موفقیت اضافه شد.');
    }

    public function categoryEdit($id) {
        $data = Category::findOrFail($id);
        return view('admin.category.edit', ['data' => $data]);
    }

    public function categoryEditSave(Request $request, $id) {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'prefix' => 'required|string|unique:categories,prefix,'.$id, // Ensure prefix is unique, excluding current category
            'image' => 'image|mimes:png|max:2048', // Allow PNG files with a maximum size of 2MB
        ]);

        // Find the category by ID
        $category = Category::findOrFail($id);

        // Update name and prefix
        $category->name = $request->name;
        $category->prefix = $request->prefix;

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Delete the old image file
            if ($category->image && file_exists(resource_path('images/cat/'.$category->image))) {
                unlink(resource_path('images/cat/'.$category->image));
            }

            // Upload and save the new image
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(resource_path('images/cat'), $imageName);
            $category->image = $imageName;
        }

        // Save the changes to the database
        $category->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'دسته بندی با موفقیت ویرایش شد.');
    }

    public function categoryDelete($id) {
        $product = Product::where('category_id', $id)->delete();
        $data = Category::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'دسته بندی با موفقیت حذف شد.');
    }




    // Products
    public function productShow() {
        $data = Product::orderBy('category_id', 'ASC')->get();
        return view('admin.product.index', ['data' => $data]);
    }

    public function productStock($id) {
        $data = Product::findOrFail($id);
        $data->update(['stock' => !$data->stock]);
        return redirect()->back();
    }

    public function productSlider($id) {
        $data = Product::findOrFail($id);
        $data->update(['slider' => !$data->slider]);
        return redirect()->back();
    }

    public function productTop($id) {
        $data = Product::findOrFail($id);
        $data->update(['top' => !$data->top]);
        return redirect()->back();
    }

    public function productAdd() {
        $category = Category::get();
        $brand = Brand::get();
        return view('admin.product.add', ['category' => $category, 'brand' => $brand]);
    }

    public function productAddSave(Request $request) {
        // Validate the form data
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'prefix' => 'required|string|unique:products',
            'weight' => 'required|numeric|min:0|max:1000',
            'image' => 'required|image|mimes:png|max:2048', // Ensure it's an image and it's a PNG file with a maximum size of 2MB
            'description' => 'nullable|string',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            // Store file in 'resources/images/cat' directory
            $image->move(resource_path('images/product'), $imageName);
        }

        try {
            // Create new product
            $product = Product::create([
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'name' => $request->name,
                'prefix' => $request->prefix,
                'weight' => $request->weight,
                'image' => $imageName, // Assuming $imageName is already defined
                'description' => $request->description,
            ]);
        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) { // MySQL error code for duplicate entry
                return redirect()->back()->with('error', 'کد نباید تکراری باشد!')->withInput();
            }
        }

        // Redirect back or to a specific route
        return redirect()->back()->with('success', 'محصول با موفقیت اضافه شد.');
    }

    public function productEdit($id) {
        $data = Product::findOrFail($id);
        $category = Category::get();
        $brand = Brand::get();
        return view('admin.product.edit', ['data' => $data, 'category' => $category, 'brand' => $brand]);
    }

    public function productEditSave(Request $request, $id) {
        // Validate the form data
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'prefix' => 'required|string|unique:products,prefix,'.$id, // Ensure prefix is unique, excluding current product
            'weight' => 'required|numeric|min:0|max:1000',
            'image' => 'image|mimes:png|max:2048', // Allow PNG files with a maximum size of 2MB
            'description' => 'nullable|string',
        ]);

        // Find the product by ID
        $product = Product::findOrFail($id);

        // Update category, brand, name, prefix, weight, and description
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->name = $request->name;
        $product->prefix = $request->prefix;
        $product->weight = $request->weight;
        $product->description = $request->description;

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Delete the old image file
            if ($product->image && file_exists(resource_path('images/product/'.$product->image))) {
                unlink(resource_path('images/product/'.$product->image));
            }

            // Upload and save the new image
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(resource_path('images/product'), $imageName);
            $product->image = $imageName;
        }

        // Save the changes to the database
        $product->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'محصول با موفقیت ویرایش شد.');
    }

    public function productDelete($id) {
        $data = Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'محصول با موفقیت حذف شد.');
    }




    // Brand
    public function brandShow() {
        $data = Brand::get();
        return view('admin.brand.index', ['data' => $data]);
    }

    public function brandAdd() {
        return view('admin.brand.add');
    }

    public function brandAddSave(Request $request) {
        // Validate the form data
        $request->validate([
            'name' => 'required|string'
        ]);

        $brand = Brand::create([
            'name' => $request->name
        ]);

        // Redirect back or to a specific route
        return redirect()->back()->with('success', 'محصول با موفقیت اضافه شد.');
    }

    public function brandEdit($id) {
        $data = Brand::findOrFail($id);
        return view('admin.brand.edit', ['data' => $data]);
    }

    public function brandEditSave(Request $request, $id) {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
        ]);

        // Find the brand by ID
        $brand = Brand::findOrFail($id);

        $brand->name = $request->name;

        // Save the changes to the database
        $brand->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'محصول با موفقیت ویرایش شد.');
    }

    public function brandDelete($id) {
        $product = Product::where('brand_id', $id)->delete();
        $data = Brand::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'محصول با موفقیت حذف شد.');
    }




    // Gallery
    public function galleryShow() {
        $data = Gallery::get();
        return view('admin.gallery.index', ['data' => $data]);
    }

    public function galleryAdd() {
        return view('admin.gallery.add');
    }

    public function galleryAddSave(Request $request) {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'prefix' => 'required|string',
            'avatar' => 'required|image|mimes:png,jpg,jpeg|max:4069', // Avatar image validation
            'images.*' => 'image|mimes:png,jpg,jpeg|max:4069', // Allow PNG files with a maximum size of 2MB for each image
            'description' => 'nullable|string',
        ]);

        try {
            // Handle avatar file upload
            $avatarName = time() . '_' . $request->file('avatar')->getClientOriginalName();
            $request->file('avatar')->move(resource_path('images/gallery'), $avatarName);

            // Handle multiple images file uploads and store their names in an array
            $imageNames = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $imageName = time() . '_' . $image->getClientOriginalName();
                    $image->move(resource_path('images/gallery'), $imageName);
                    $imageNames[] = $imageName;
                }
            }

            // Create a new gallery record
            Gallery::create([
                'name' => $request->name,
                'location' => $request->location,
                'prefix' => $request->prefix,
                'avatar' => $avatarName,
                'images' => $imageNames,
                'description' => $request->description,
            ]);

            // Redirect back with success message
            return redirect()->back()->with('success', 'گالری با موفقیت افزوده شد.');
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error occurred while adding gallery: ' . $e->getMessage());

            // Redirect back with error message
            return redirect()->back()->with('error', 'خطایی رخ داده است. لطفا دوباره تلاش کنید.');
        }
    }

    public function galleryEdit($id) {
        $data = Gallery::findOrFail($id);
        return view('admin.gallery.edit', ['data' => $data]);
    }

    public function galleryEditSave(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'avatar' => 'image|mimes:jpeg,png,jpg|max:4096', // Allow JPEG, PNG, JPG files with a maximum size of 4MB
            'images.*' => 'image|mimes:jpeg,png,jpg|max:4096', // Allow JPEG, PNG, JPG files with a maximum size of 4MB for each image
            'description' => 'nullable|string',
        ]);

        try {
            $gallery = Gallery::findOrFail($id);

            // Update gallery details
            $gallery->name = $request->name;
            $gallery->location = $request->location;
            $gallery->description = $request->description;

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                $avatarName = time() . '_' . $avatar->getClientOriginalName();
                $avatar->move(resource_path('images/gallery'), $avatarName); // Changed from storeAs
                $gallery->avatar = $avatarName;
            }

            // Handle multiple images upload
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $imageName = time() . '_' . $image->getClientOriginalName();
                    $image->move(resource_path('images/gallery'), $imageName); // Changed from storeAs
                    $images[] = $imageName;
                }
                $gallery->images = $images; // Store the array directly without json_encode
            }

            // Save the gallery
            $gallery->save();

            return redirect()->back()->with('success', 'گالری با موفقیت ویرایش شد.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطا! لطفا مجددا تلاش کنید');
        }
    }

    public function galleryDelete($id) {
        $data = Gallery::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'محصول با موفقیت حذف شد.');
    }



    // Variable
    public function variableShow() {
        $data = Variable::get();
        return view('admin.variable.index', ['data' => $data]);
    }

    public function variableAdd() {
        return view('admin.variable.add');
    }

    public function variableAddSave(Request $request) {
        // Validate the form data
        $request->validate([
            'title' => 'required|string',
            'type' => 'required',
            'value' => 'required|string',
        ]);

        try {
            // Create a new gallery record
            Variable::create([
                'title' => $request->title,
                'type' => $request->type,
                'value' => $request->value,
            ]);

            // Redirect back with success message
            return redirect()->back()->with('success', 'لینک با موفقیت افزوده شد.');
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error occurred while adding gallery: ' . $e->getMessage());

            // Redirect back with error message
            return redirect()->back()->with('error', 'خطایی رخ داده است. لطفا دوباره تلاش کنید.');
        }
    }

    public function variableEdit($id) {
        $data = Variable::findOrFail($id);
        return view('admin.variable.edit', ['data' => $data]);
    }

    public function variableEditSave(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'type' => 'required',
            'value' => 'required|string',
        ]);

        try {
            $gallery = Variable::findOrFail($id);

            // Update gallery details
            $gallery->title = $request->title;
            $gallery->type = $request->type;
            $gallery->value = $request->value;

            // Save the gallery
            $gallery->save();

            return redirect()->back()->with('success', 'لینک با موفقیت ویرایش شد.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطا! لطفا مجددا تلاش کنید');
        }

    }

    public function variableDelete($id) {
        $data = Variable::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'محصول با موفقیت حذف شد.');
    }
}

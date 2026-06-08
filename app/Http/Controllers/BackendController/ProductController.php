<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Mail\NewProductMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Product List
    public function index()
    {
        $products = Product::with('category')->get();

        return view(
            'backend.pages.product.index',
            compact('products')
        );
    }

    // Create Page
    public function create()
    {
        $categories = Category::all();

        return view(
            'backend.pages.product.create',
            compact('categories')
        );
    }

    // Store Product
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'sale_price' => 'required|numeric|min:0',
            'original_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // Thumbnail Upload
        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {

            $thumbnail = $request->file('thumbnail')->store('product', 'public');
        }

        // Gallery Upload
        $gallery = [];

        if ($request->hasFile('gallery')) {

            foreach ($request->file('gallery') as $image) {
                $gallery[] = $image->store(
                    'product/gallery',
                    'public'
                );
            }
        }

        $product = Product::create([

            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),

            'thumbnail' => $thumbnail,

            'gallery' => implode(',', $gallery),

            'sale_price' => $request->sale_price,
            'original_price' => $request->original_price,
            'stock' => $request->stock,
            'description' => $request->description,
            'color' => $request->color,
            'weight' => $request->weight,

        ]);

        $users = User::all();

        foreach ($users as $user) {

            Mail::to($user->email)
                ->send(
                    new NewProductMail($product)
                );
        }

        return redirect()
            ->route('product.index')
            ->with(
                'success',
                'Product added successfully'
            );
    }

    // Edit Page
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();

        return view('backend.pages.product.edit', compact('product', 'categories'));
    }

    // Update Product
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'sale_price' => 'required|numeric|min:0',
            'original_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);
        $product = Product::findOrFail($id);

        // Thumbnail
        $thumbnail = $product->thumbnail;

        if (
            $request->hasFile(
                'thumbnail'
            )
        ) {

            // Delete old thumbnail
            if (
                $product->thumbnail
            ) {

                Storage::disk('public')
                    ->delete(
                        $product->thumbnail
                    );
            }

            $thumbnail = $request
                ->file('thumbnail')
                ->store(
                    'product',
                    'public'
                );
        }

        // Gallery Update
        $gallery = $product->gallery;

        if (
            $request->hasFile(
                'gallery'
            )
        ) {

            // Delete old gallery
            if (
                $product->gallery
            ) {

                $oldGallery = explode(
                    ',',
                    $product->gallery
                );

                foreach (
                    $oldGallery as $image
                ) {

                    Storage::disk(
                        'public'
                    )->delete(
                        $image
                    );
                }
            }

            // Upload new gallery
            $newGallery = [];

            foreach (
                $request->file(
                    'gallery'
                ) as $image
            ) {

                $newGallery[] =
                    $image->store(
                        'product/gallery',
                        'public'
                    );
            }

            $gallery = implode(
                ',',
                $newGallery
            );
        }

        $product->update([

            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),

            'thumbnail' => $thumbnail,
            'gallery' => $gallery,

            'sale_price' => $request->sale_price,
            'original_price' => $request->original_price,
            'stock' => $request->stock,
            'description' => $request->description,
            'color' => $request->color,
            'weight' => $request->weight,

        ]);

        return redirect()
            ->route('product.index');
    }

    // Delete Product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete Thumbnail
        if ($product->thumbnail) {

            Storage::disk('public')
                ->delete(
                    $product->thumbnail
                );
        }

        // Delete Gallery
        if ($product->gallery) {

            $galleryImages = explode(
                ',',
                $product->gallery
            );

            foreach (
                $galleryImages as $image
            ) {

                Storage::disk(
                    'public'
                )->delete($image);
            }
        }

        $product->delete();

        return redirect()
            ->route('product.index');
    }
}

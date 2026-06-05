<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('backend.pages.category.index', compact('categories'));
    }

    public function create()
    {
        return view('backend.pages.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name'  => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'

        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = $request->file('image')->store('category', 'public');
        }

        Category::create([

            'name'  => $request->name,

            'slug'  => Str::slug($request->name),

            'image' => $imageName,
        ]);

        return redirect()->route('category.index')->with('success', 'Category Added Successfully');
    }
    public function edit($id)
    {
        $category = Category::findorFail($id);
        return view('backend.pages.category.edit', compact ('category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);

        $category = Category::findorFail($id);
        $imageName = $category->image;

        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->store('category', 'public');
        }

        $category->update([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'image' => $imageName,
        ]);

        return redirect()->route('category.index');
    }

    public function destroy($id)
    {
        $category = Category::findorFail($id);
        $category->delete();
        return redirect()->route('category.index');
    }
}

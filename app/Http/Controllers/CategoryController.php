<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('dashboard.categories.index', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'created_at' => 'required|date',
        ]);
        Category::create([
            'name' => $request->name,
            'created_at' => $request->created_at,
        ]);
        return redirect()->route('dashboard.categories')->with('success', 'Category created successfully!');
    }
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('dashboard.categories.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'created_at' => 'required|date',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'created_at' => $request->created_at,
        ]);

        return redirect()->route('dashboard.categories')->with('success', 'Category updated successfully!');
    }
    

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category deleted.');
    }
}

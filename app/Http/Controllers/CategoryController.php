<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
public function index()
{
    $categories = Category::all();

    return view('categories.index', compact('categories'));
}

    public function create()
    {
        return view('categories.create');
    }
    public function show(Category $category)
{
    return view('categories.show', compact('category'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'nullable',
    ]);

    Category::create([
        'name' => $request->name,
        'description' => $request->description,
        'user_id' => auth()->id(), 
    ]);

    return redirect()->route('categories.index');
}

public function edit(Category $category)
{
    return view('categories.edit', compact('category'));
}

public function update(Request $request, Category $category)
{
    $category->update([
        'name' => $request->name
    ]);

    return redirect()->route('categories.index');
}

public function destroy(Category $category )
{
    $category->delete();

    return redirect()->route('categories.index');
}
}
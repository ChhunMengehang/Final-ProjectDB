<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->search;

        $tasks = Task::where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->get();

        $categories = Category::where('name', 'like', "%{$keyword}%")
                              ->get();

        return view('search', compact(
            'keyword',
            'tasks',
            'categories'
        ));
    }
}

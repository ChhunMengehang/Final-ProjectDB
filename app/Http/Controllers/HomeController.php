<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function index()
{
    $totalTasks = Task::count();
    $completedTasks = Task::where('status', 'completed')->count();
    $pendingTasks = Task::where('status', 'pending')->count();
    $totalCategories = Category::count();
    
    // Fetch the 5 most recent tasks
    $recentTasks = Task::latest()->take(5)->get();

    return view('home', compact(
        'totalTasks',
        'completedTasks',
        'pendingTasks',
        'totalCategories',
        'recentTasks'
    ));
}


}

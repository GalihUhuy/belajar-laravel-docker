<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with("category")->latest();

        if ($request->filled("search")) {
            $query->where("title", "like", "%" . $request->search . "%");
        }

        if (in_array($request->status, ["pending", "in_progress", "completed"], true)) {
            $query->where("status", $request->status);
        }

        if ($request->filled("category_id")) {
            $query->where("category_id", $request->category_id);
        }

        $tasks = $query->paginate(5)->withQueryString();
        $categories = Category::orderBy("name")->get();
        $categoryStats = Category::withCount("tasks")->orderBy("name")->get();
        $topCategory = $categoryStats->sortByDesc("tasks_count")->first();

        $totalTasks = Task::count();
        $pendingTasks = Task::where("status", "pending")->count();
        $inProgressTasks = Task::where("status", "in_progress")->count();
        $completedTasks = Task::where("status", "completed")->count();

        return view("tasks.index", compact(
            "tasks",
            "categories",
            "categoryStats",
            "topCategory",
            "totalTasks",
            "pendingTasks",
            "inProgressTasks",
            "completedTasks"
        ));
    }

    public function create()
    {
        $categories = Category::orderBy("name")->get();

        return view("tasks.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => "required|string|max:255",
            "description" => "nullable|string",
            "status" => "required|in:pending,in_progress,completed",
            "due_date" => "nullable|date",
            "category_id" => "nullable|exists:categories,id",
        ]);

        Task::create($validated);

        return redirect()
            ->route("tasks.index")
            ->with("success", "Tugas berhasil ditambahkan!");
    }

    public function edit(Task $task)
    {
        $categories = Category::orderBy("name")->get();

        return view("tasks.edit", compact("task", "categories"));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            "title" => "required|string|max:255",
            "description" => "nullable|string",
            "status" => "required|in:pending,in_progress,completed",
            "due_date" => "nullable|date",
            "category_id" => "nullable|exists:categories,id",
        ]);

        $task->update($validated);

        return redirect()
            ->route("tasks.index")
            ->with("success", "Tugas berhasil diperbarui!");
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route("tasks.index")
            ->with("success", "Tugas berhasil dihapus!");
    }
}

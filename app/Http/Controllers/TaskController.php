<?php

namespace App\Http\Controllers;
// use Illuminate\Console\View\Components\Task;
// use Illuminate\Console\View\Components\Categorie;
// use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Task;
use Symfony\Component\HttpFoundation\Request;

class TaskController extends Controller
{

    public function index()
        {
            $tasks = Task::with(['user','category'])->get();
            return view('tasks.index', compact('tasks'));
        }

            public function create()
        {
            $categories = Categorie::all();
            return view('tasks.create', compact('categories'));
        }

        public function edit(Task $task)
        {
            $categories = Categorie::all();
            return view('tasks.edit', compact('task','categories'));
        }


        public function store(Request $request)
        {
            $request->valedate([
                'title' => 'required',
                'category_id' => 'required|exists:categories,id'
            ]);

            Task::create([
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
                'user_id' => auth()->id(),
                'category_id' => $request->category_id
            ]);

            return redirect()->route('tasks.index')->with('success','Task Added');
        }

        public function update(Request $request, Task $task)
        {
            $request->validate([
                'title' => 'required',
                'category_id' => 'required|exists:categories,id'
            ]);

            $task->update($request->all());

            return redirect()->route('tasks.index')->with('success','Updated');
        }


        public function destroy(Task $task)
        {
            $task->delete();

            return redirect()->back()->with('success','Moved to Archive');
        }


        public function trashed()
        {
            $tasks = Task::onlyTrashed()->get();
            return view('tasks.trashed', compact('tasks'));
        }

        public function restore($id)
        {
            Task::withTrashed()->find($id)->restore();

            return back()->with('success','Restored');
        }


        public function forceDelete($id)
        {
            Task::withTrashed()->find($id)->forceDelete();

            return back()->with('success','Deleted Permanently');
        }
}

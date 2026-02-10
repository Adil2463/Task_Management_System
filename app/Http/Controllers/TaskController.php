<?php

namespace App\Http\Controllers;


use App\Models\Task;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
       
        // $tasks = Task::where('user_id' , auth()->id())->latest()->paginate(3);
        // return $tasks;
        $tasks = Task::query()
            ->when($request->input('search'), function ($query, $search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->paginate(3)
            ->withQueryString();
        return Inertia::render('Tasks/index' , [
            'tasks' => $tasks,
            'filters' => $request->only('search'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return Inertia::render('Tasks/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request )
    {
        //
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        
           $task =  Task::create([
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => auth()->id()
            ]);

          return redirect()->route('tasks.index');  

          
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $tasks = Task::where('user_id' , Auth::id())->findOrFail($id);

        return inertia::render('Tasks/Edit' , [
            'tasks'=>$tasks,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        $task = Task::where('user_id' , Auth::id())->findOrFail($id);
         $task->update([
                'title' => $request->title,
                'description' => $request->description,
                // 'user_id' => auth()->id()
            ]);

          return redirect()->route('tasks.index'); 


    }

    public function updateStatus(Request $request, string $id)
    {
        //
        $validated = $request->validate([
            'status' => 'required|in:pending,done',
        ]);
        $task = Task::where('user_id' , Auth::id())->findOrFail($id);
         $task->update([
                'status' => $request->status,
                
            ]);

          return back();
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $task = Task::where('user_id' , Auth::id())->findOrFail($id);
        $task->delete();


        return redirect()->route('tasks.index');

    }
}

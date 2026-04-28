<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;
use App\Models\task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('Task.index', compact('tasks'));
    }

    public function create()
    {
        return view('Task.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:225',
            'status' => 'done',
        ]);
        Task::create($validatedData);
        return redirect('Task');
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
        return view('Task.edit', compact('task'));
    }

    public function update(Task $request, $id)
    {
      
     
    {
        $task = Task::findOrFail($id);
        $newStatus = ($task->status === 'done') ? 'not done' : 'done';

        $task->update([
            'status' => $newStatus
        ]);
        return redirect()->route('Task.index')->with('success', 'Status berhasil diperbarui!');
    }
        }

  public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('Task.index')
                         ->with('success', 'Tugas berhasil dihapus');
    }
}   
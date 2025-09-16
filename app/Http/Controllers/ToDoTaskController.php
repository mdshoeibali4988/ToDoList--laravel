<?php

namespace App\Http\Controllers;

use App\Models\ToDoTask;
use Illuminate\Http\Request;

class ToDoTaskController extends Controller
{
    // 1️⃣ Index: show all tasks with filtering + pagination
    public function index(Request $request)
    {
        $query = ToDoTask::query();

        // Apply filtering
        if ($request->filled('filter_field') && $request->filled('filter_value')) {
            $field = $request->filter_field;
            $value = $request->filter_value;

            if (in_array($field, ['title', 'description', 'startdate', 'enddate'])) {
                $query->where($field, 'LIKE', "%$value%");
            }
        }

        $tasks = $query->orderBy('id', 'asc')->paginate(5)->withQueryString();

        return view('todotask.index', compact('tasks'));
    }

    // 2️⃣ Store task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after_or_equal:startdate',
            'fileupload' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:2048',
        ]);

        $task = new ToDoTask();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->startdate = $request->startdate;
        $task->enddate = $request->enddate;

        if ($request->hasFile('fileupload')) {
            $file = $request->file('fileupload');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $task->fileupload = $filename;
        }

        $task->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'task' => $task]);
        }

        return redirect()->route('todotask.index')->with('success', 'Task created successfully!');
    }

    // 3️⃣ Edit task (return JSON for AJAX)
   public function edit($id)
{
    $task = ToDoTask::findOrFail($id);

    // If AJAX request, return JSON (used by our SPA)
    if (request()->ajax()) {
        return response()->json($task);
    }

    // fallback (if someone visits /todotask/{id}/edit in browser)
    return view('todotask.edit', compact('task'));
}

    // 4️⃣ Update task
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after_or_equal:startdate',
            'fileupload' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:2048',
        ]);

        $task = ToDoTask::findOrFail($id);
        $fileName = $task->fileupload;

        if ($request->hasFile('fileupload')) {
            $file = $request->file('fileupload');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'startdate' => $request->startdate,
            'enddate' => $request->enddate,
            'fileupload' => $fileName,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'task' => $task]);
        }

        return response()->json([
    'success' => true,
    'id' => $todotask->id,
    'title' => $todotask->title,
    'description' => $todotask->description,
    'startdate' => $todotask->startdate,
    'enddate' => $todotask->enddate,
    'fileupload' => $fileName
]);

        // return redirect()->route('todotask.index')->with('success', 'Task updated successfully!');
    }

    // 5️⃣ Delete task
    public function destroy($id)
    {
        $task = ToDoTask::findOrFail($id);

        if ($task->fileupload && file_exists(public_path('uploads/'.$task->fileupload))) {
            unlink(public_path('uploads/'.$task->fileupload));
        }

        $task->delete();

        return redirect()->route('todotask.index')->with('success', 'Task deleted successfully!');
    }
}

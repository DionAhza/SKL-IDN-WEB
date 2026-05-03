<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $subject = $request->input('subject', '');
        $search  = $request->input('search', '');

        $tasks = Task::with('creator')
            ->when($subject, fn($q) => $q->where('subject', $subject))
            ->when($search,  fn($q) => $q->where('task_name','like',"%$search%"))
            ->latest()
            ->paginate(20)
            ->appends($request->query());

        $subjects = Task::subjects();
        return view('teacher.tasks.index', compact('tasks','subjects','subject','search'));
    }

    public function create()
    {
        $subjects = Task::subjects();
        return view('teacher.tasks.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject'     => ['required', 'in:' . implode(',', Task::subjects())],
            'task_name'   => ['required','string','max:255'],
            'description' => ['nullable','string','max:1000'],
            'is_active'   => ['sometimes','boolean'],
        ]);

        // Check duplicate
        $exists = Task::where('subject',$data['subject'])
            ->where('task_name',$data['task_name'])
            ->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['task_name'=>'Task ini sudah ada untuk subject tersebut.']);
        }

        Task::create([...$data, 'created_by' => auth()->id(), 'is_active' => $request->boolean('is_active', true)]);

        return redirect()->route('teacher.tasks.index')
            ->with('success',"Task \"{$data['task_name']}\" berhasil dibuat.");
    }

    public function edit(Task $task)
    {
        $subjects = Task::subjects();
        return view('teacher.tasks.edit', compact('task','subjects'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'subject'     => ['required', 'in:' . implode(',', Task::subjects())],
            'task_name'   => ['required','string','max:255'],
            'description' => ['nullable','string','max:1000'],
            'is_active'   => ['sometimes','boolean'],
        ]);

        // Check duplicate excluding self
        $exists = Task::where('subject',$data['subject'])
            ->where('task_name',$data['task_name'])
            ->where('id','!=',$task->id)
            ->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['task_name'=>'Task ini sudah ada untuk subject tersebut.']);
        }

        $task->update([...$data, 'is_active' => $request->boolean('is_active', true)]);
        return redirect()->route('teacher.tasks.index')->with('success','Task berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('teacher.tasks.index')->with('success','Task berhasil dihapus.');
    }
}

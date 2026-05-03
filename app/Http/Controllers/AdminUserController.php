<?php
namespace App\Http\Controllers;

use App\Http\Requests\AdminUserRequest;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'  => User::count(),
            'total_siswa'  => User::where('role','siswa')->count(),
            'total_guru'   => User::where('role','guru')->count(),
            'total_admin'  => User::where('role','admin')->count(),
            'total_tasks'  => Task::count(),
            'total_subs'   => Submission::count(),
            'pending_subs' => Submission::where('status','pending')->count(),
        ];
        $recentUsers = User::latest()->limit(8)->get();
        return view('admin.dashboard', compact('stats','recentUsers'));
    }

    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, fn($q) => $q->where('name','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%"))
            ->when($request->role,   fn($q) => $q->where('role',$request->role))
            ->when($request->major,  fn($q) => $q->where('major',$request->major))
            ->latest()
            ->paginate(20)
            ->appends($request->query());

        return view('admin.users.index', compact('users'));
    }

    public function create() { return view('admin.users.create'); }

    public function store(AdminUserRequest $request)
    {
        User::create($request->validated());
        return redirect()->route('admin.users.index')->with('success','User berhasil ditambahkan.');
    }

    public function edit(User $user) { return view('admin.users.edit', compact('user')); }

    public function update(AdminUserRequest $request, User $user)
    {
        $data = $request->validated();
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success','User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success','User berhasil dihapus.');
    }

    // Admin: manage all tasks
    public function tasks(Request $request)
    {
        $tasks = Task::with('creator')
            ->when($request->subject, fn($q) => $q->where('subject',$request->subject))
            ->latest()->paginate(25)->appends($request->query());
        $subjects = Task::subjects();
        return view('admin.tasks.index', compact('tasks','subjects'));
    }

    public function taskDestroy(Task $task)
    {
        $task->delete();
        return redirect()->route('admin.tasks.index')->with('success','Task dihapus.');
    }
}

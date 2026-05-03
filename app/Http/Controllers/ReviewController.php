<?php
namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // ── Teacher Dashboard: all submissions ────────────────────────────
    public function dashboard(Request $request)
    {
        $search  = $request->input('search','');
        $class   = $request->input('class','');
        $major   = $request->input('major','');
        $subject = $request->input('subject','');
        $task_id = $request->input('task_id','');
        $status  = $request->input('status','');

        $submissions = Submission::with(['user','task'])
            ->when($search,  fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%$search%")))
            ->when($class,   fn($q) => $q->whereHas('user', fn($u) => $u->where('class',$class)))
            ->when($major,   fn($q) => $q->whereHas('user', fn($u) => $u->where('major',$major)))
            ->when($subject, fn($q) => $q->where('subject',$subject))
            ->when($task_id, fn($q) => $q->where('task_id',$task_id))
            ->when($status,  fn($q) => $q->where('status',$status))
            ->latest()
            ->paginate(25)
            ->appends($request->query());

        $classes  = User::where('role','siswa')->whereNotNull('class')->distinct()->orderBy('class')->pluck('class');
        $majors   = ['RPL','TKJ','DKV'];
        $subjects = Task::subjects();
        $tasks    = Task::orderBy('subject')->orderBy('task_name')->get();

        $stats = [
            'total'    => Submission::count(),
            'pending'  => Submission::where('status','pending')->count(),
            'approved' => Submission::where('status','approved')->count(),
            'rejected' => Submission::where('status','rejected')->count(),
        ];

        return view('teacher.dashboard', compact(
            'submissions','stats','classes','majors','subjects','tasks',
            'search','class','major','subject','task_id','status'
        ));
    }

    // ── Show single submission ────────────────────────────────────────
    public function show(Submission $submission)
    {
        $submission->load('user','task');
        $history = Submission::where('user_id',$submission->user_id)
            ->where('task_id',$submission->task_id)
            ->latest()
            ->get();

        return view('teacher.show', compact('submission','history'));
    }

    // ── Approve ───────────────────────────────────────────────────────
    public function approve(Request $request, Submission $submission)
    {
        $request->validate([
            'grade'   => ['required','numeric','min:0','max:100'],
            'comment' => ['nullable','string','max:1000'],
        ]);

        $submission->update([
            'status'  => 'approved',
            'grade'   => $request->grade,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success','Submission berhasil disetujui.');
    }

    // ── Reject ────────────────────────────────────────────────────────
    public function reject(Request $request, Submission $submission)
    {
        $request->validate([
            'comment' => ['required','string','max:1000'],
        ]);

        $submission->update([
            'status'  => 'rejected',
            'grade'   => null,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success','Submission ditolak.');
    }

    // ── Rekap Table ───────────────────────────────────────────────────
    public function rekap(Request $request)
    {
        $search  = $request->input('search','');
        $class   = $request->input('class','');
        $major   = $request->input('major','');
        $subject = $request->input('subject','');
        $status  = $request->input('status','');

        // Get latest submission per (user, task) pair
        $latestIds = Submission::selectRaw('MAX(id) as id')
            ->groupBy('user_id','task_id')
            ->pluck('id');

        $rows = Submission::with(['user','task'])
            ->whereIn('id', $latestIds)
            ->when($search,  fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%$search%")))
            ->when($class,   fn($q) => $q->whereHas('user', fn($u) => $u->where('class',$class)))
            ->when($major,   fn($q) => $q->whereHas('user', fn($u) => $u->where('major',$major)))
            ->when($subject, fn($q) => $q->where('subject',$subject))
            ->when($status,  fn($q) => $q->where('status',$status))
            ->join('users','submissions.user_id','=','users.id')
            ->orderBy('users.name')
            ->orderBy('submissions.subject')
            ->select('submissions.*')
            ->paginate(30)
            ->appends($request->query());

        $classes  = User::where('role','siswa')->whereNotNull('class')->distinct()->orderBy('class')->pluck('class');
        $majors   = ['RPL','TKJ','DKV'];
        $subjects = Task::subjects();

        return view('teacher.rekap', compact(
            'rows','classes','majors','subjects',
            'search','class','major','subject','status'
        ));
    }
}

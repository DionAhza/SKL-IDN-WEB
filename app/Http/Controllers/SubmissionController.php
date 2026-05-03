<?php
namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    // ── Student Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $user    = auth()->user();
        $major   = strtoupper($user->major ?? '');
        $subjects = Task::subjects();

        // Tasks visible to this student: their major's IT subject + English + Diniyah
        $allowedSubjects = collect(['English','Diniyah']);
        if (in_array($major, ['RPL','TKJ','DKV'])) {
            $allowedSubjects->prepend($major);
        }

        $tasks = Task::where('is_active', true)
            ->whereIn('subject', $allowedSubjects)
            ->orderBy('subject')
            ->orderBy('task_name')
            ->get();

        // Get latest submission per task for this student
        $latestSubs = Submission::where('user_id', $user->id)
            ->whereIn('task_id', $tasks->pluck('id'))
            ->get()
            ->groupBy('task_id')
            ->map(fn($group) => $group->sortByDesc('created_at')->first());

        $grouped = $tasks->groupBy('subject');

        // Progress stats
        $totalTasks    = $tasks->count();
        $approvedCount = $latestSubs->filter(fn($s) => $s->status === 'approved')->count();

        return view('student.dashboard', compact('user','grouped','latestSubs','totalTasks','approvedCount'));
    }

    // ── Show submission form (always creates new) ─────────────────────
    public function create(Task $task)
    {
        $user  = auth()->user();
        $major = strtoupper($user->major ?? '');

        // Guard: IT subjects must match major
        if (in_array($task->subject, ['RPL','TKJ','DKV']) && $task->subject !== $major) {
            abort(403, 'Anda tidak punya akses ke task ini.');
        }

        $historyCount = Submission::where('user_id',$user->id)->where('task_id',$task->id)->count();
        return view('student.submit', compact('task','historyCount'));
    }

    // ── Store new submission (NEVER update existing) ──────────────────
    public function store(Request $request, Task $task)
    {
        $user  = auth()->user();
        $major = strtoupper($user->major ?? '');

        if (in_array($task->subject, ['RPL','TKJ','DKV']) && $task->subject !== $major) {
            abort(403);
        }

        $data = $this->validateBySubject($request, $task->subject);
        $data['user_id']  = $user->id;
        $data['task_id']  = $task->id;
        $data['subject']  = $task->subject;
        $data['status']   = 'pending';

        // File upload
        if ($request->hasFile('flyer')) {
            $data['flyer'] = $request->file('flyer')->store('flyers','public');
        }
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('submissions','public');
        }

        Submission::create($data); // ALWAYS new record

        return redirect()->route('student.dashboard')
            ->with('success',"Submission untuk \"{$task->task_name}\" berhasil dikirim!");
    }

    // ── View submission history for a task ────────────────────────────
    public function history(Task $task)
    {
        $user        = auth()->user();
        $submissions = Submission::where('user_id',$user->id)
            ->where('task_id',$task->id)
            ->latest()
            ->paginate(10);

        return view('student.history', compact('task','submissions'));
    }

    // ── Validation rules by subject ───────────────────────────────────
    private function validateBySubject(Request $request, string $subject): array
    {
        $base = [
            'notes' => ['nullable','string','max:500'],
        ];

        return match(true) {
            in_array($subject,['RPL','TKJ']) => $request->validate([
                ...$base,
                'project_name'    => ['required','string','max:255'],
                'link_repo'       => ['nullable','url','max:500'],
                'link_project'    => ['nullable','url','max:500'],
                'link_demo_video' => ['nullable','url','max:500'],
                'flyer'           => ['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            ]),

            $subject === 'DKV' => $request->validate([
                ...$base,
                'project_name'    => ['required','string','max:255'],
                'link_project'    => ['nullable','url','max:500'],
                'link_demo_video' => ['nullable','url','max:500'],
                'flyer'           => ['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            ]),

            $subject === 'English' => $request->validate([
                ...$base,
                'project_name'    => ['required','string','max:255'],
                'video_title'     => ['required','string','max:255'],
                'link_youtube'    => ['nullable','url','max:500'],
            ]),

            $subject === 'Diniyah' => $request->validate([
                ...$base,
                'project_name'       => ['required','string','max:255'],
                'video_title'        => ['required','string','max:255'],
                'link_shorts'        => ['nullable','url','max:500'],
                'link_youtube_diniyah'=> ['nullable','url','max:500'],
                'sosmed_link'        => ['nullable','url','max:500'],
                'link_gambar'        => ['nullable','url','max:500'],
            ]),

            default => $request->validate($base),
        };
    }
}

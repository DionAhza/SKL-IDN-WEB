<?php
namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        return match(auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru'  => redirect()->route('teacher.dashboard'),
            'siswa' => redirect()->route('student.dashboard'),
            default => redirect()->route('login'),
        };
    }
}

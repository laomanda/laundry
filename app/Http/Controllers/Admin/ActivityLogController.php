<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan halaman daftar aktivitas log.
     */
    public function index()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);

        return view('admin.activity_logs', ['logs' => $logs]);
    }
}

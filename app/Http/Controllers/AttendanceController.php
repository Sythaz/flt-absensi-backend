<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // // Mendapatkan data attendance dengan relasi user
        // // Jika ada query string 'q', filter attendance berdasarkan 'user_id'
        // $attendances = Attendance::with('user')
        //     ->when(request()->q, function ($attendances) {
        //         // Filter berdasarkan 'user_id' yang sama dengan nilai dari 'q'
        //         $attendances->where('user_id', request()->q);
        //     })
        //     // Batasi hasil ke 10 data per halaman
        //     ->paginate(10);

        // Mendapatkan data attendance dengan relasi user
        // Jika ada query string 'name', filter attendance berdasarkan nama user yang mengandung nilai dari 'name'
        // Urutkan hasil dalam urutan descending berdasarkan kolom 'id'
        // Batasi hasil ke 10 data per halaman
        $attendances = Attendance::with('user')
            ->when($request->input('name'), function ($query, $name) {
                // Filter berdasarkan nama user yang mengandung nilai dari 'name'
                $query->whereHas('user', function ($query) use ($name) {
                    $query->where('name', 'like', "%.$name.%");
                });
            })->orderBy('id', 'desc')->paginate(10);

        return view('pages.absensi.index', compact('attendances'));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // index
    public function index(Request $request)
    {
        $date = $request->input('date');
        $currentUser = $request->user();
        $query = Attendance::where('user_id', $currentUser->id);
        
        if ($date) {
            $query->where('date', $date);
        }
        
        $attendance = $query->get();

        return response([
            'message' => 'Success fetching attendance data',
            'data' => $attendance
        ], 200);
    }

    //checkin
    public function checkin(Request $request)
    {
        // Validate the request data
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        // Save the attendance record
        $attendance = new Attendance();
        $attendance->user_id = auth()->id(); // Assuming the user is authenticated
        $attendance->date = now()->format('Y-m-d'); // Date of the attendance
        $attendance->time_in = now()->format('H:i:s'); // Time of checkin
        $attendance->latlon_in = $request->latitude . ',' . $request->longitude; // Latitude and longitude of checkin
        $attendance->save(); // Save the attendance record to the database

        return response(['message' => 'Check-in successful', 'attendance' => $attendance], 200);
    }

    // checkout
    public function checkout(Request $request)
    {
        // Validate the request data
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        // get today attendance
        $attendance = Attendance::where('user_id', $request->user()->id)
            ->whereDate('date', now()->format('Y-m-d'))
            ->first();

        // check if attendance not found
        if (!$attendance) {
            return response(['message' => 'Check-in first'], 400);
        }

        // save the checkout time
        $attendance->time_out = now()->format('H:i:s'); // Time of checkout
        $attendance->latlon_out = $request->latitude . ',' . $request->longitude; // Latitude and longitude of checkout
        $attendance->save(); // Save the attendance record to

        return response()->json(['message' => 'Check-out successful', 'attendance' => $attendance], 200);
    }

    // check is checkedin
    public function isCheckedIn(Request $request)
    {
        // Get today's attendance for the authenticated user
        $attendance = Attendance::where('user_id', $request->user()->id)
            ->whereDate('date', now()->format('Y-m-d'))
            ->first();

        $isCheckout = $attendance ? $attendance->time_out : false;

        return response([
            'checked_in' => $attendance ? true : false,
            'checked_out' => $isCheckout ? true : false,
        ], 200);
    }
}

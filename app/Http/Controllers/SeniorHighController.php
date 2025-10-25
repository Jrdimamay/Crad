<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class SeniorHighController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('program', 'senior_high')
            ->get()
            ->groupBy('group_number');

        return view('super_admin.seniorhighappointment', compact('appointments'));
    }
    public function getGroup($groupNo)
    {
        $appointments = Appointment::where('group_number', $groupNo)
            ->where('program', 'senior_high')
            ->get();

        if ($appointments->isEmpty()) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        $groupData = [
            'group_number'        => $appointments->first()->group_number,
            'research_title'      => $appointments->first()->research_title,
            'phase'               => $appointments->first()->phase,
            'program'             => $appointments->first()->program,
            'program_level'       => $appointments->first()->program_level,
            'date_of_appointment' => $appointments->first()->date_of_appointment,
            'status'              => $appointments->first()->status,
            'members'             => $appointments->map(function ($appt) {
                return [
                    'student_num'  => $appt->student_num,
                    'student_name' => $appt->student_name,
                    'gender'       => $appt->gender ?? '-',
                    'or_number'    => $appt->or_number ?? '-',
                ];
            }),
        ];

        return response()->json($groupData);
    }

    // Update entire group including fields and members
    public function updateGroup(Request $request, $groupNo)
    {
        $data = $request->validate([
            'group_number'        => 'required|string',
            'research_title'      => 'required|string',
            'phase'               => 'required|string',
            'date_of_appointment' => 'required|date',
            'status'              => 'required|string',
            'members'             => 'array'
        ]);

        // Update main appointment info for the whole group
        $updated = Appointment::where('group_number', $groupNo)
            ->update([
                'group_number'        => $data['group_number'],
                'research_title'      => $data['research_title'],
                'phase'               => $data['phase'],
                'date_of_appointment' => $data['date_of_appointment'],
                'status'              => $data['status'],
            ]);

        if ($updated) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 500);
    }

    // Remove a member (set group_number and research_title to null)
    public function removeMember(Request $request, $studentNum)
    {
        $updated = Appointment::where('student_num', $studentNum)
            ->update([
                'group_number' => null,
                'research_title' => null
            ]);

        if ($updated) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 500);
    }
}

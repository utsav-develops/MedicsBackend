<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class eMARRemindersController extends Controller
{
    // Function to get all reminders
    public function index()
    {
        $reminders = DB::connection('mysql_secondary')->table('eMARReminders')
            ->select('*')
            ->get();

        return response()->json(['result' => $reminders, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get a specific reminder by ID
    public function show($id)
    {
        $reminder = DB::connection('mysql_secondary')->table('eMARReminders')
            ->where('ReminderID', $id)
            ->select('*')
            ->first();

        return response()->json(['result' => $reminder, 'message' => 'Success', 'status' => 1]);
    }

    // Function to create a new reminder
    public function store(Request $request)
    {
        $reminderID = DB::connection('mysql_secondary')->table('eMARReminders')
            ->insertGetId($request->all());

        return response()->json(['result' => $reminderID, 'message' => 'Created', 'status' => 1], 201);
    }

    // Function to update a specific reminder by ID
    public function update(Request $request, $id)
    {
        DB::connection('mysql_secondary')->table('eMARReminders')
            ->where('ReminderID', $id)
            ->update($request->all());

        return response()->json(['result' => $id, 'message' => 'Updated', 'status' => 1], 200);
    }

    // Function to delete a specific reminder by ID
    public function destroy($id)
    {
        DB::connection('mysql_secondary')->table('eMARReminders')
            ->where('ReminderID', $id)
            ->delete();

        return response()->json(['result' => $id, 'message' => 'Deleted', 'status' => 1], 204);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class eMARController extends Controller
{
    // Function to get all medications
    public function index()
    {
        $medications = DB::connection('mysql_secondary')->table('eMAR')
            ->select('*')
            ->get();

        return response()->json(['result' => $medications, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get a specific medication by ID
    public function show($id)
    {
        $medication = DB::connection('mysql_secondary')->table('eMAR')
            ->where('MedicationID', $id)
            ->select('*')
            ->first();

        return response()->json(['result' => $medication, 'message' => 'Success', 'status' => 1]);
    }

    // Function to create a new medication record
    public function store(Request $request)
    {
        $medicationID = DB::connection('mysql_secondary')->table('eMAR')
            ->insertGetId($request->all());

        return response()->json(['result' => $medicationID, 'message' => 'Created', 'status' => 1], 201);
    }

    // Function to update a specific medication record by ID
    public function update(Request $request, $id)
    {
        DB::connection('mysql_secondary')->table('eMAR')
            ->where('MedicationID', $id)
            ->update($request->all());

        return response()->json(['result' => $id, 'message' => 'Updated', 'status' => 1], 200);
    }

    // Function to delete a specific medication record by ID
    public function destroy($id)
    {
        DB::connection('mysql_secondary')->table('eMAR')
            ->where('MedicationID', $id)
            ->delete();

        return response()->json(['result' => $id, 'message' => 'Deleted', 'status' => 1], 204);
    }
}

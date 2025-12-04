<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use App\eMAR;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicationController extends Controller
{
    public function index()
    {
        $medications = DB::connection('mysql_secondary')->table('Medications')
            ->select('MedicationID', 'MedicationName', 'Route', 'Dose', 'Indications', 'SecondChoice', 'CategoryID', 'SubCategoryID', 'IngredientID')
            ->get();

        return response()->json(['result' => $medications, 'message' => 'Success', 'status' => 1]);
    }

    public function show($id)
    {
        $medication = DB::connection('mysql_secondary')->table('Medications')
            ->where('MedicationID', $id)
            ->first();

        return response()->json(['result' => $medication, 'message' => 'Success', 'status' => 1]);
    }

    public function store(Request $request)
    {
        $medication = DB::connection('mysql_secondary')->table('Medications')
            ->insert($request->all());

        return response()->json(['result' => $medication, 'message' => 'Created', 'status' => 1]);
    }

    public function update(Request $request, $id)
    {
        $medication = DB::connection('mysql_secondary')->table('Medications')
            ->where('MedicationID', $id)
            ->update($request->all());

        return response()->json(['result' => $medication, 'message' => 'Updated', 'status' => 1]);
    }

    public function destroy($id)
    {
        DB::connection('mysql_secondary')->table('Medications')
            ->where('MedicationID', $id)
            ->delete();

        return response()->json(['message' => 'Deleted', 'status' => 1]);
    }

    // Custom method to fetch medication details by name
    public function getMedicationDetails(Request $request)
    {
        $medicationName = $request->query('name');
        $details = DB::connection('mysql_secondary')->table('Medications')
            ->where('MedicationName', $medicationName)
            ->get();

        return response()->json(['result' => $details, 'message' => 'Success', 'status' => 1]);
    }

    // Method to update eMAR table with medication details
    public function updateEmar(Request $request, $id)
    {
        $emar = eMAR::findOrFail($id);
        $emar->update($request->all());

        return response()->json(['result' => $emar, 'message' => 'Updated', 'status' => 1]);
    }
}

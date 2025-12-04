<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class eMARStockController extends Controller
{
    // Function to get all stock records
    public function index()
    {
        $stocks = DB::connection('mysql_secondary')->table('eMARStock')
            ->select('*')
            ->get();

        return response()->json(['result' => $stocks, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get a specific stock record by ID
    public function show($id)
    {
        $stock = DB::connection('mysql_secondary')->table('eMARStock')
            ->where('StockID', $id)
            ->select('*')
            ->first();

        return response()->json(['result' => $stock, 'message' => 'Success', 'status' => 1]);
    }

    // Function to create a new stock record
    public function store(Request $request)
    {
        $stockID = DB::connection('mysql_secondary')->table('eMARStock')
            ->insertGetId($request->all());

        return response()->json(['result' => $stockID, 'message' => 'Created', 'status' => 1], 201);
    }

    // Function to update a specific stock record by ID
    public function update(Request $request, $id)
    {
        DB::connection('mysql_secondary')->table('eMARStock')
            ->where('StockID', $id)
            ->update($request->all());

        return response()->json(['result' => $id, 'message' => 'Updated', 'status' => 1], 200);
    }

    // Function to delete a specific stock record by ID
    public function destroy($id)
    {
        DB::connection('mysql_secondary')->table('eMARStock')
            ->where('StockID', $id)
            ->delete();

        return response()->json(['result' => $id, 'message' => 'Deleted', 'status' => 1], 204);
    }
}

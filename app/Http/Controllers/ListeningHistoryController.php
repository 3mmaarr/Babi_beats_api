<?php

namespace App\Http\Controllers;

use App\Models\ListeningHistory;
use Illuminate\Http\Request;

class ListeningHistoryController extends Controller
{
    public function index()
    {
        return ListeningHistory::all();
    }

    public function show($id)
    {
        return ListeningHistory::findOrFail($id);
    }

    public function store(Request $request)
    {
        $history = ListeningHistory::create($request->all());
        return response()->json($history, 201);
    }

    public function update(Request $request, $id)
    {
        $history = ListeningHistory::findOrFail($id);
        $history->update($request->all());
        return response()->json($history, 200);
    }

    public function destroy($id)
    {
        ListeningHistory::destroy($id);
        return response()->json(null, 204);
    }
}

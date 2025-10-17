<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Todos;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return Todos::all();
    }

    public function store(Request $request)
{

     $todo = Todos::create([
    'name' => $request->name,
    'description' => $request->description,
    'is_completed' => $request->is_completed ?? 0,
    'start_date' => $request->start_date,
    'due_date' => $request->due_date,               // make sure this is sent in the request
]);

return response()->json($todo, 201);
}

    public function show($id)
    {
        return Todos::findOrFail($id);
    }

    public function update(Request $request, $id)
{
    $todo = Todos::findOrFail($id);

    // validate only the fields you want to allow
    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'description' => 'sometimes|string|nullable',
        'is_completed' => 'sometimes|integer|in:0,1',
        'start_date' => 'sometimes|date',
        'due_date' => 'sometimes|date',
    ]);

    $todo->update($validated);

    return response()->json($todo, 200);
}

    public function destroy($id)
    {
        Todos::destroy($id);
        return response()->json(null, 204);
    }


}

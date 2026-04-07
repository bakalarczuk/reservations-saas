<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TableRequest;
use App\Http\Resources\TableResource;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $tables = $request->user()->restaurant->tables()->orderBy('sort_order')->get();

        return TableResource::collection($tables);
    }

    public function store(TableRequest $request)
    {
        $table = $request->user()->restaurant->tables()->create($request->validated());

        return new TableResource($table);
    }

    public function update(TableRequest $request, Table $table)
    {
        $this->authorize('update', $table);

        $table->update($request->validated());

        return new TableResource($table);
    }

    public function destroy(Table $table)
    {
        $this->authorize('delete', $table);

        $table->delete();

        return response()->noContent();
    }
}

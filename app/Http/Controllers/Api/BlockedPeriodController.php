<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlockedPeriodRequest;
use App\Http\Resources\BlockedPeriodResource;
use App\Models\BlockedPeriod;
use Illuminate\Http\Request;

class BlockedPeriodController extends Controller
{
    public function index(Request $request)
    {
        $periods = $request->user()->restaurant
            ->blockedPeriods()
            ->orderByDesc('starts_at')
            ->get();

        return BlockedPeriodResource::collection($periods);
    }

    public function store(BlockedPeriodRequest $request)
    {
        $period = $request->user()->restaurant
            ->blockedPeriods()
            ->create($request->validated());

        return new BlockedPeriodResource($period);
    }

    public function update(BlockedPeriodRequest $request, BlockedPeriod $blockedPeriod)
    {
        $this->authorize('update', $blockedPeriod);

        $blockedPeriod->update($request->validated());

        return new BlockedPeriodResource($blockedPeriod);
    }

    public function destroy(BlockedPeriod $blockedPeriod)
    {
        $this->authorize('delete', $blockedPeriod);

        $blockedPeriod->delete();

        return response()->noContent();
    }
}

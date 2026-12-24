<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreFarmRequest;
use App\Http\Requests\UpdateFarmRequest;
use App\Models\Farm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmController extends Controller
{

use AuthorizesRequests;
/**
     * Display the farmer's farms.
     */
    public function index(Request $request): View
    {
        $farms = Farm::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('farms.index', compact('farms'));
    }

    /**
     * Show the form for creating a farm.
     */
    public function create(): View
    {
        $this->authorize('create', Farm::class);

        return view('farms.create');
    }

    /**
     * Store a newly created farm.
     */
    public function store(StoreFarmRequest $request): RedirectResponse
    {
        $request->user()->farms()->create($request->validated());

        return redirect()
            ->route('farmer.farms.index')
            ->with('success', 'Farm created successfully.');
    }

    /**
     * Show the form for editing a farm.
     */
    public function edit(Farm $farm): View
    {
        $this->authorize('update', $farm);

        return view('farms.edit', compact('farm'));
    }

    /**
     * Update the specified farm.
     */
    public function update(
        UpdateFarmRequest $request,
        Farm $farm
    ): RedirectResponse {
        $farm->update($request->validated());

        return redirect()
            ->route('farmer.farms.index')
            ->with('success', 'Farm updated successfully.');
    }

    /**
     * Remove the specified farm.
     */
    public function destroy(Farm $farm): RedirectResponse
    {
        $this->authorize('delete', $farm);

        $farm->delete();

        return redirect()
            ->route('farmer.farms.index')
            ->with('success', 'Farm deleted successfully.');
    }
}

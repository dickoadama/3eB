<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContributionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $contributions = Contribution::with('member')->orderBy('payment_date', 'desc')->paginate(10);
        return view('contributions.index', compact('contributions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $members = Member::orderBy('last_name')->orderBy('first_name')->get();
        $member_id = $request->get('member_id');
        return view('contributions.create', compact('members', 'member_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_paid' => 'boolean',
        ]);

        $validated['is_paid'] = $request->boolean('is_paid');

        Contribution::create($validated);

        return redirect()->route('contributions.index')
            ->with('success', 'Cotisation ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contribution $contribution): View
    {
        $contribution->load('member');
        return view('contributions.show', compact('contribution'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contribution $contribution): View
    {
        $contribution->load('member');
        $members = Member::orderBy('last_name')->orderBy('first_name')->get();
        return view('contributions.edit', compact('contribution', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contribution $contribution): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_paid' => 'boolean',
        ]);

        $validated['is_paid'] = $request->boolean('is_paid');

        $contribution->update($validated);

        return redirect()->route('contributions.show', $contribution)
            ->with('success', 'Cotisation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contribution $contribution): RedirectResponse
    {
        $contribution->delete();

        return redirect()->route('contributions.index')
            ->with('success', 'Cotisation supprimée avec succès.');
    }
}
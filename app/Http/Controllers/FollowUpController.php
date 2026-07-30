<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    /**
     * Display all follow-ups.
     */
    public function index()
    {
        $followUps = FollowUp::with('lead')
            ->latest()
            ->paginate(10);

        return view('followups.index', compact('followUps'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $leads = Lead::all();

        return view('followups.create', compact('leads'));
    }

    /**
     * Store follow-up.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'follow_up_date' => 'required|date',
            'notes' => 'required',
            'status' => 'required|in:pending,completed'
        ]);

        FollowUp::create($request->all());

        return redirect()->route('followups.index')
            ->with('success', 'Follow-up added successfully.');
    }

    /**
     * Display follow-up.
     */
    public function show(FollowUp $followUp)
    {
        return view('followups.show', compact('followUp'));
    }

    /**
     * Edit form.
     */
    public function edit($id)
    {
        $followUp = FollowUp::findOrFail($id);

        $leads = Lead::all();

        return view('followups.edit', compact('followUp', 'leads'));
    }
    /**
     * Update follow-up.
     */
    public function update(Request $request, FollowUp $followUp)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'follow_up_date' => 'required|date',
            'notes' => 'required',
            'status' => 'required|in:pending,completed'
        ]);

        $followUp->update($request->all());

        return redirect()->route('followups.index')
            ->with('success', 'Follow-up updated successfully.');
    }

    /**
     * Delete follow-up.
     */
    public function destroy(FollowUp $followUp)
    {
        $followUp->delete();

        return redirect()->route('followups.index')
            ->with('success', 'Follow-up deleted successfully.');
    }
}

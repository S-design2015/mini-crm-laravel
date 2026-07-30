<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    // Display all leads with search, filters, pagination
    public function index(Request $request)
    {
        $query = Lead::with('user');
        if (auth()->user()->role == 'sales') {
            $query->where('user_id', auth()->id());
        }

        // Search by lead name
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assigned sales user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by source
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        // Filter by created date
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date,
                $request->to_date
            ]);
        }

        $leads = $query->paginate(10);

        $users = User::where('role', 'sales')->get();

        return view('leads.index', compact('leads', 'users'));
    }

    // Show create form
    public function create()
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized');
        }
        $users = User::where('role', 'sales')->get();

        return view('leads.create', compact('users'));
    }

    // Store lead
    public function store(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'expected_value' => 'required|numeric'
        ]);

        Lead::create($request->all());

        return redirect()->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    // Show lead details
    public function show(Lead $lead)
    {
        if (
            auth()->user()->role == 'sales' &&
            $lead->user_id != auth()->id()
        ) {
            abort(403, 'Unauthorized');
        }
        return view('leads.show', compact('lead'));
    }

    // Show edit form
    public function edit(Lead $lead)
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized');
        }
        $users = User::where('role', 'sales')->get();

        return view('leads.edit', compact('lead', 'users'));
    }

    // Update lead
    public function update(Request $request, Lead $lead)
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'expected_value' => 'required|numeric'
        ]);

        $lead->update($request->all());

        return redirect()->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    // Delete lead
    public function destroy(Lead $lead)
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Unauthorized');
        }
        $lead->delete();

        return redirect()->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }
}

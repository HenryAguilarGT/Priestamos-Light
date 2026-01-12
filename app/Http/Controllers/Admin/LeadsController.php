<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DeviceDetection;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    use DeviceDetection;
    /**
     * Display all leads
     */
    public function index(Request $request)
    {
        $query = Lead::with(['assignedUser', 'customer'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('id_digits', 'like', '%' . $request->search . '%');
            });
        }

        $leads = $query->paginate(20);

        $stats = [
            'new' => Lead::where('status', Lead::STATUS_NEW)->count(),
            'contacted' => Lead::where('status', Lead::STATUS_CONTACTED)->count(),
            'converted' => Lead::where('status', Lead::STATUS_CONVERTED)->count(),
            'total' => Lead::count(),
        ];

        return view($this->viewPath('admin.leads', 'index'), compact('leads', 'stats'));
    }

    /**
     * Show lead details
     */
    public function show(Lead $lead)
    {
        $lead->load(['assignedUser', 'customer']);
        $users = User::where('is_active', true)->get();
        
        return view($this->viewPath('admin.leads', 'show'), compact('lead', 'users'));
    }

    /**
     * Update lead status
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,converted,rejected',
            'notes' => 'nullable|string',
        ]);

        $lead->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $lead->notes,
            'contacted_at' => $request->status === Lead::STATUS_CONTACTED && !$lead->contacted_at 
                ? now() 
                : $lead->contacted_at,
        ]);

        return redirect()->back()->with('success', 'Estado actualizado exitosamente');
    }

    /**
     * Assign lead to user
     */
    public function assign(Request $request, Lead $lead)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $lead->update(['assigned_to' => $request->assigned_to]);

        return redirect()->back()->with('success', 'Lead asignado exitosamente');
    }

    /**
     * Add notes to lead
     */
    public function addNotes(Request $request, Lead $lead)
    {
        $request->validate([
            'notes' => 'required|string',
        ]);

        $existingNotes = $lead->notes ? $lead->notes . "\n\n---\n\n" : '';
        $newNotes = $existingNotes . '[' . now()->format('Y-m-d H:i') . '] ' . auth()->user()->name . ":\n" . $request->notes;

        $lead->update(['notes' => $newNotes]);

        return redirect()->back()->with('success', 'Nota agregada exitosamente');
    }

    /**
     * API endpoint to capture leads from landing page
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_digits' => 'required|string|size:4',
            'phone' => 'required|string|max:20',
        ]);

        $lead = Lead::create([
            'id_digits' => $request->id_digits,
            'phone' => $request->phone,
            'status' => Lead::STATUS_NEW,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead captured successfully',
            'lead_id' => $lead->id,
        ]);
    }
}

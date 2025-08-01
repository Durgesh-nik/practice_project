<?php

namespace Modules\Leads\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Leads\Models\Lead;
use Illuminate\Support\Str;

class LeadsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Lead::latest()->get();
        return response()->json($leads);
        // return view('leads::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {

    //     return view('leads::create');
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:128',
            'contact_person' => 'required|string|max:64',
            'contact_person_role' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:128',
            'phone' => 'nullable|string|max:16',
            'secondary_phone' => 'nullable|array',
            'address' => 'nullable|string',
        ]);

        $lead = Lead::create([
            'id' => Str::uuid(),
            'name' => $validated['name'],
            'contact_person' => $validated['contact_person'],
            'contact_person_role' => $validated['contact_person_role'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'secondary_phone' => isset($validated['secondary_phone']) ? json_encode($validated['secondary_phone']) : null,
            'address' => $validated['address'] ?? null,
        ]);

        return response()->json($lead, 201);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $lead = Lead::findOrFail($id);
        return response()->json($lead);
        // return view('leads::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit($id)
    // {
    //     return view('leads::edit');
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:128',
            'contact_person' => 'sometimes|required|string|max:64',
            'contact_person_role' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:128',
            'phone' => 'nullable|string|max:16',
            'secondary_phone' => 'nullable|array',
            'address' => 'nullable|string',
        ]);

        $lead->update([
            'name' => $validated['name'] ?? $lead->name,
            'contact_person' => $validated['contact_person'] ?? $lead->contact_person,
            'contact_person_role' => $validated['contact_person_role'] ?? $lead->contact_person_role,
            'email' => $validated['email'] ?? $lead->email,
            'phone' => $validated['phone'] ?? $lead->phone,
            'secondary_phone' => isset($validated['secondary_phone']) ? json_encode($validated['secondary_phone']) : $lead->secondary_phone,
            'address' => $validated['address'] ?? $lead->address,
        ]);

        return response()->json($lead);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $lead = Lead::findOrFail($id);
        $lead->delete();

        return response()->json(['message' => 'Lead deleted successfully']);
    }
}

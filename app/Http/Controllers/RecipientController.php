<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Http\Request;

class RecipientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipients = Recipient::orderBy('created_at', 'desc')->paginate(10);
        return view('recipients.index', compact('recipients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('recipients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rpt' => 'nullable|string|max:255',
            'app_password' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        try {
            Recipient::create($request->all());
            return redirect()->route('recipients.index')->with('success', 'Recipient created successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create recipient. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

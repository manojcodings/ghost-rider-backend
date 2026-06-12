<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of contact messages (Admin only).
     */
    public function index()
    {
        return response()->json(Contact::orderBy('id', 'desc')->get());
    }

    /**
     * Store a newly created contact message in storage (Public).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'message' => 'required|string',
        ]);

        // Map camelCase from frontend input to snake_case in db
        $contact = Contact::create([
            'full_name' => $validated['fullName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
        ]);

        return response()->json([
            'message' => 'Your message has been sent successfully.',
            'contact' => $contact
        ], 210);
    }

    /**
     * Remove the specified resource from storage (Admin only).
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json([
            'message' => 'Contact message deleted successfully'
        ]);
    }
}

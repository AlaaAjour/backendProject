<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //index,show, store
    public function index()
    {
        $contacts = Contact::latest()->get();

        return response()->json($contacts);
    }

    public function show(Contact $contact)
    {
        return response()->json($contact);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($validated);

        return response()->json([
            'message' => 'Message sent successfully',
            'data' => $contact
        ], 201);
    }
}

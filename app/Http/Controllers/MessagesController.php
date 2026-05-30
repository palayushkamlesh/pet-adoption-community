<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessagesController extends Controller
{

    public function index(){
        $messages = \App\Models\Messages::all();
        return view("messages.index",compact("messages"));
    }
    
    public function create() {
        return view("messages.create");
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);
    
        \App\Models\Messages::create($request->all());
    
        $request->session()->flash('success', 'Message created successfully!');
    
        // Check if the request comes from the admin or UI
        if ($request->is('admin/*')) {
            // Redirect to admin messages index
            return redirect()->route('messages-index');
        } else {
            // Redirect back to the UI page or show a success message
            return back()->with('success', 'Your message has been submitted!');
        }
    }
    
}

<?php

namespace App\Http\Controllers;
use App\Http\Controllers\PetsController;
use Illuminate\Http\Request;

class AdoptionrequestsController extends Controller
{
    public function create($petId) {
        
        $adoptionrequests = \App\Models\Adoptionrequests::all();
        $pets = \App\Models\Pets::findOrFail($petId);
        return view("adoptionrequests.create", compact("adoptionrequests","pets"));
    }

    

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:15',
            'family_status' => 'required|in:Single,With Family',
            'dog_food' => 'required|string',
            'accommodation_type' => 'required|in:House,Apartment,Farm',
            'house_ownership' => 'nullable|in:Rented,Owned',
            'has_pets' => 'required|boolean',
            'appointment_needed' => 'required|boolean',
            'pet_id' => 'required|exists:pets,id',
        ]);

        $post = $request->all();

        \App\Models\Adoptionrequests::create($post);

        $request->session()->flash('success', "your adoption requests taken on account");

        return redirect()->route('ui-index');

    //   return  response()->json("your adoption requests taken on account",200);
    }
}

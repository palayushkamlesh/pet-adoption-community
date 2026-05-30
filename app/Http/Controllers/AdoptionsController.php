<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdoptionsController extends Controller
{
    public function index(){
        $adoptions = \App\Models\Adoptions::with('pets')->get();
        #-------- for not display status spproved on main screen
        $adoptions = \App\Models\Adoptions::where('status', '!=', 'approved')
        ->where('status', '!=', 'approved')
        ->get();
        #-------
        return view("adoptions.index",compact("adoptions"));

    }
    
    public function create() {
        
        $pets = \App\Models\Pets::all();
        $users = \App\Models\Users::all();
        return view("adoptions.create", compact("pets","users"));

        // return view("adoptions.create");
    }

    

    public function store(Request $request) {
        $post = $request->all();

        \App\Models\Adoptions::create($post);

      return  response()->json("adoptions created successfully",200);
    }
    
    public function edit($id) {
        $adoptions = \App\Models\Adoptions::find($id);
        return view("adoptions.edit",compact("adoptions"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Adoptions::where('id',$post['id'])->update($post);

      return  response()->json("adoptions updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Adoptions::where("id", $id)->delete();
        
        $request->session()->flash('success', "Adoptions Deleted Successfully");

        return redirect()->route('adoptions-index');
    }

    public function view($id)
    {
        // Find the appointment by ID
        $adoptions = \App\Models\Adoptions::findOrFail($id);

        // Return the view with the appointment data
        return view('adoptions.view', compact('adoptions'));
    }
}

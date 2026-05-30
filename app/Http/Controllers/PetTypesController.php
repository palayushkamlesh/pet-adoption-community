<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PetTypesController extends Controller
{
    public function index(){
        $petTypes = \App\Models\PetTypes::all();
        return view("petTypes.index",compact("petTypes"));
    }
    
    public function create() {
        return view("petTypes.create");
    }

    public function store(Request $request) {
        $post = $request->all();

        \App\Models\PetTypes::create($post);

      return  response()->json("petTypes created successfully",200);
    }

    public function edit($id) {
        $petTypes = \App\Models\PetTypes::find($id);
        return view("petTypes.edit",compact("petTypes"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\PetTypes::where('id',$post['id'])->update($post);

      return  response()->json("petTypes updated successfully",200);
    }

    public function delete(Request $request, $id)
    {
        \App\Models\PetTypes::where("id", $id)->delete();
        
        $request->session()->flash('success', "petTypes Deleted Successfully");

        return redirect()->route('petTypes-index');
    }
}

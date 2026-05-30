<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlansController extends Controller
{
    public function index(){
        $plans = \App\Models\Plans::all();
        return view("plans.index",compact("plans"));
    }
    
    public function create() {
        return view("plans.create");
    }

    public function store(Request $request) {
        
        $post = $request->all();

        \App\Models\Plans::create($post);

      return  response()->json("plans created successfully",200);
    }
    
    public function edit($id) {
        $plans = \App\Models\Plans::find($id);
        return view("plans.edit",compact("plans"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Plans::where('id',$post['id'])->update($post);

      return  response()->json("plans updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Plans::where("id", $id)->delete();
        
        $request->session()->flash('success', "Plans Deleted Successfully");

        return redirect()->route('plans-index');
    }
}

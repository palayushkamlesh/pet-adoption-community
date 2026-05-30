<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionsController extends Controller
{
    public function index(){
        $subscriptions = \App\Models\Subscriptions::all();
        return view("subscriptions.index",compact("subscriptions"));
    }
    
    public function create() {
        $users = \App\Models\Users::all();
        $plans= \App\Models\Plans::all();
        return view("subscriptions.create",compact("users","plans"));
    }

    public function store(Request $request) {
        
        $post = $request->all();

        \App\Models\Subscriptions::create($post);

      return  response()->json("subscriptions created successfully",200);
    }
    
    public function edit($id) {
        $subscriptions = \App\Models\Subscriptions::find($id);
        return view("subscriptions.edit",compact("subscriptions"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Subscriptions::where('id',$post['id'])->update($post);

      return  response()->json("subscriptions updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Subscriptions::where("id", $id)->delete();
        
        $request->session()->flash('success', "Subscriptions Deleted Successfully");

        return redirect()->route('subscriptions-index');
    }
}

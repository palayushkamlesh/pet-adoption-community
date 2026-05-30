<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function index(){
        // $announcements = \App\Models\Announcements::all();
        // return view("announcements.index",compact("announcements"));
        $announcements  = \App\Models\Announcements ::with('users')->get();
        return view("announcements.index",compact("announcements"));
    }
    
    public function create() {
        $users = \App\Models\Users::all();
        return view("announcements.create", compact("users"));
    }

    public function store(Request $request) {
        $post = $request->all();

        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = $file->getClientOriginalName();
            $file->storeAs('',$filename, ['disk' => 'public']);
            $post['image_url'] = $filename;
        }

        \App\Models\Announcements::create($post);

      return  response()->json("announcements created successfully",200);
    }
    
    public function edit($id) {
        $announcements = \App\Models\Announcements::find($id);
        return view("announcements.edit",compact("announcements"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Announcements::where('id',$post['id'])->update($post);

      return  response()->json("announcements updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Announcements::where("id", $id)->delete();
        
        $request->session()->flash('success', "Announcements Deleted Successfully");

        return redirect()->route('announcements-index');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function index(){
        $comments = \App\Models\Comments::with('pets')->get();
        return view("comments.index",compact("comments"));
    }
    
    public function create() {
        
        $pets = \App\Models\Pets::all();
        $users = \App\Models\Users::all();
        return view("comments.create", compact("pets","users"));

        // return view("adoptions.create");
    }

    public function store(Request $request) {

        $validated = $request->validate([
            'comment' => 'required|string|max:255',
            'pet_id' => 'required|exists:pets,id',
            'user_id' => 'required|exists:users,id', // Assuming logged-in user
        ]);
        
    //     $post = $request->all();

    //     \App\Models\Comments::create($post);

    //   return  response()->json("comments created successfully",200);

    \App\Models\Comments::create($request->all());
    
    $request->session()->flash('success', 'Comment created successfully!');

    // Check if the request comes from the admin or UI
    if ($request->is('admin/*')) {
        // Redirect to admin messages index
        return redirect()->route('comments-index');
    } else {
        // Redirect back to the UI page or show a success message
        return back()->with('success', 'Your message has been submitted!');
    }


    }
    
    public function edit($id) {
        $comments = \App\Models\Comments::find($id);
        return view("comments.edit",compact("comments"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Comments::where('id',$post['id'])->update($post);

      return  response()->json("comments updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Comments::where("id", $id)->delete();
        
        $request->session()->flash('success', "Comments Deleted Successfully");

        return redirect()->route('comments-index');
    }
 
}
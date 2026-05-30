<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PetsController extends Controller
{
    // public function view(){
    //     $pets = \App\Models\Pets::all();
    //     return view("pets.view",compact("pets"));
    // }
    public function show(){
        $pets = \App\Models\Pets::all();
        return view("pets.show",compact("pets"));
    }
    public function index(){

        $pets = \App\Models\Pets::with('petype')->get();
        return view("pets.index",compact("pets"));
        // $pets = \App\Models\Pets::all();
        // return view("pets.index",compact("pets"));
    }
    
    public function create() {
        $petTypes = \App\Models\PetTypes::all();
        return view("pets.create",compact("petTypes"));  
        // return view("pets.create");
    }

    public function store(Request $request) {
        $post = $request->all();

        if ($request->hasFile('photo_url')) {
            $file = $request->file('photo_url');
            $filename = $file->getClientOriginalName();
            $file->storeAs('',$filename, ['disk' => 'public']);
            $post['photo_url'] = $filename;
        }

        \App\Models\Pets::create($post);

      return  response()->json("pets created successfully",200);
    }
// public function store(Request $request)
// {
//     // 1. Validate input
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'breed' => 'required|string|max:255',
//         'age' => 'required|integer',
//         'size' => 'required|string',
//         'color' => 'required|string',
//         'description' => 'required|string',
//         'photo_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
//         'status' => 'required|in:active,inactive',
//     ]);

//     // 2. Initialize data
//     $post = $request->all();

//     // 3. Handle file upload
//     if ($request->hasFile('photo_url')) {
//         $file = $request->file('photo_url');
//         $filename = time() . '_' . $file->getClientOriginalName(); // Generate a unique filename
//         $file->storeAs('images', $filename, ['disk' => 'public']); // Save in 'public/images'
//         $post['photo_url'] = $filename; // Update file path in data
//     }

//     // 4. Save data to database
//     try {
//         \App\Models\Pets::create($post); // Save pet data to database
//         return response()->json(["message" => "Pet created successfully"], 201);
//     } catch (\Exception $e) {
//         return response()->json(["error" => "Failed to create pet", "details" => $e->getMessage()], 500);
//     }
// }

    
    public function edit($id) {
        $pets = \App\Models\Pets::find($id);
        return view("pets.edit",compact("pets"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        if ($request->hasFile('photo_url')) {
            $file = $request->file('photo_url');
            $filename = $file->getClientOriginalName();
            $file->storeAs($filename, ['disk' => 'public']);
            $post['photo_url'] = $filename;
        }

        \App\Models\Pets::where('id',$post['id'])->update($post);

      return  response()->json("pets updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Pets::where("id", $id)->delete();
        
        $request->session()->flash('success', "Pets Deleted Successfully");

        return redirect()->route('pets-index');
    }
}

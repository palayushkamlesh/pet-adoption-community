<?php

namespace App\Http\Controllers;
use App\Models\Users;
use App\Models\Comments;
use App\Models\Admin\AdminAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\PetsController;
use Illuminate\Http\Request;

class UiController extends Controller
{
    public function index(){
        $user = Auth::user(); // Get the authenticated user
        $ui = \App\Models\Ui::all();
        return view("ui.index",compact("ui", "user"));
    }



    public function show(){
        $pets = \App\Models\Pets::all();
        $comments = Comments::all();
       
        
        $announcements = \App\Models\Announcements::latest('created_at')->get();
        $ui = \App\Models\Ui::all();
        return view("ui.show",compact("ui","pets","announcements","comments"));
    }


   

    public function view($id){
        // $pets = \App\Models\Pets::all();
        // Fetch a single pet by its ID
    $pets = \App\Models\Pets::find($id);

    // Check if pet exists
    if (!$pets) {
        return redirect()->route('pets.index')->with('error', 'Pet not found!');
    }
        $ui = \App\Models\Ui::all();
        return view("ui.view",compact("ui","pets"));
    }

    // public function account(){
    //     // Check if the user is authenticated
    //     if (Auth::check()) {
    //         $user = Auth::user(); // Get the authenticated user
    //         $ui = \App\Models\Ui::all();
    //         return view("ui.account", compact("ui", "user"));
    //     }
    
    //     // If not authenticated, redirect to login
    //     return redirect()->route('admin.login')->with('error', 'Please login to view your profile.');
    // }

    public function account()
{
    // Ensure the user is authenticated
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    // Get the authenticated user's data
    $user = Auth::user();

    // Fetch any additional data if needed
    $ui = \App\Models\Ui::all();

    return view('ui.account', compact('ui', 'user'));
}


    public function updateAccount(Request $request)
{
    // Validate the form input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . Auth::id(), // Avoid email conflict with other users
        'password' => 'nullable|min:8', // Password is optional
        'current_password' => 'required', // Require current password for security
        'phone' => 'required|digits_between:10,15', // Add validation for phone number
        'address' => 'nullable|string|max:255', // Add validation for address
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    // Verify the current password
    if (!Hash::check($request->current_password, Auth::user()->password)) {
        return back()->withErrors(['current_password' => 'The current password is incorrect.']);
    }

    // Get the authenticated user
    $user = Auth::user();

    // Update the user's profile
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone; // Add phone field update
    $user->address = $request->address; // Add address field update

    // Update password if provided
    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    // Handle profile picture upload
    if ($request->hasFile('profile_image')) {
        // Delete the old profile image if it exists
        if ($user->profile_image && \Storage::exists('public/' . $user->profile_image)) {
            \Storage::delete('public/' . $user->profile_image);
        }

        // Store the new image
        $path = $request->file('profile_image')->store('profile_image', 'public');
        $user->profile_image = $path;
    }

    $user->save();

    return redirect()->route('ui-account')->with('success', 'Profile updated successfully!');
}

}

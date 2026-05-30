<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class AppointmentsController extends Controller
{
    public function index()
    {
        $appointments = \App\Models\Appointments::all();
        // Retrieve all appointments that are not 'complete' or 'completed'
        // $appointments = \App\Models\Appointments::where('status', '!=', 'complete')
        //     ->where('status', '!=', 'completed')
        //     ->get();
        return view("appointments.index", compact("appointments"));

    }

    // public function create() {
    //     return view("doctors.create");
    // }

    public function create()
    {
        $users = \App\Models\Users::all();
        $pets = \App\Models\Pets::all();
        $slots = \App\Models\Slots::all();
        // $slots = \App\Models\Slots::available()->get(); // Only get available slots
        return view("appointments.create", compact("users", "pets", "slots"));
    }


    // public function create() {
    //     $users = \App\Models\Users::all();
    //     $doctors = \App\Models\Doctors::all();

    //     // Get slots that are not associated with completed appointments
    //     $slots = \App\Models\Slots::whereDoesntHave('appointments', function ($query) {
    //         $query->where('status', 'completed');
    //     })->get();

    //     return view("appointments.create", compact("users", "doctors", "slots"));
    // }

    //     public function create(Request $request)
// {
//     $users = \App\Models\Users::all();
//     $doctors = \App\Models\Doctors::all();

    //     $selectedDate = $request->input('date');

    //     if ($selectedDate) {
//         // Get all slots that are not associated with a completed appointment on the selected date
//         $slots = \App\Models\Slots::whereDoesntHave('appointments', function ($query) use ($selectedDate) {
//             $query->where('status', 'completed')
//                   ->where('date', $selectedDate);
//         })->get();
//     } else {
//         // Get all slots if no date is selected yet
//         $slots = \App\Models\Slots::all();
//     }

    //     return view("appointments.create", compact("users", "doctors", "slots", "selectedDate"));
// }

    // In AppointmentController.php

    // public function getAvailableSlots(Request $request)
// {
//     $selectedDate = $request->input('date');

    //     // Retrieve slots that are not overlapping with existing appointments on the selected date
//     $slots = \App\Models\Slots::whereDoesntHave('appointments', function ($query) use ($selectedDate) {
//         $query->where('date', $selectedDate)
//               ->where(function ($subQuery) {
//                   $subQuery->whereColumn('slots.start_time', '<', 'appointments.end_time')
//                            ->whereColumn('slots.end_time', '>', 'appointments.start_time');
//               });
//     })->get();

    //     return response()->json(['slots' => $slots]);
// }

    public function getAvailableSlots($date)
    {
        // Fetch all slots

        // Fetch booked slots for the selected date
        $bookedSlots = \App\Models\Appointments::whereDate('date', $date)
            ->pluck('slots_id')
            ->toArray();
        $availableSlots = \App\Models\Slots::whereNotIn('id', $bookedSlots)->get();

        return response()->json([
            'slots' => $availableSlots
        ]);
    }















    // public function store(Request $request) {
    //     $post = $request->all();

    //     \App\Models\Appointments::create($post);

    //   return  response()->json("appointments created successfully",200);
    // }

    public function store(Request $request)
    {
        $post = $request->all();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = $file->getClientOriginalName();
            $file->storeAs($filename, ['disk' => 'public']);
            $post['attachment'] = $filename;
        }

        #-------------------------------------
        //     $request->validate([
        //         'users_id' => 'required|exists:users,id',
        //         'doctors_id' => 'required|exists:doctors,id',
        //         'slots_id' => 'required|exists:slots,id',
        //         'date' => 'required|date',
        //         'symptons' => 'nullable|string',
        //         'status' => 'required|string',
        //         'location' => 'nullable|string',
        //         'description' => 'nullable|string',
        //         'contact' => 'nullable|numeric',
        //         'attachment' => 'nullable|file',
        //     ]);

        //     // Check if status is completed
        // if ($request->status === 'Completed') {
        //     // Find the slot
        //     $slot = \App\Models\Slots::find($request->slots_id);

        //     if ($slot) {
        //         // Mark slot as unavailable
        //         $slot->update(['is_available' => false]);
        //     }
        //     $slot = \App\Models\Slots::available()->get();
        // }

        #-----------------------------------------------------------


        \App\Models\Appointments::create($post);

        $request->session()->flash('success', "Appointments created Successfully");

        return redirect()->route('appointments-index');
    }

    public function edit($id)
    {
        $appointments = \App\Models\Appointments::find($id);
        return view("appointments.edit", compact("appointments"));
    }

    // public function update(Request $request) {
    //     $post = $request->all();

    //     unset($post['_token']);

    //     \App\Models\Appointments::where('id',$post['id'])->update($post);

    //   return  response()->json("appointments updated successfully",200);
    // }

    public function update(Request $request)
    {
        $post = $request->all();

        unset($post['_token']);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = $file->getClientOriginalName();
            $file->storeAs($filename, ['disk' => 'public']);
            $post['attachment'] = $filename;
        }

        \App\Models\Appointments::where('id', $post['id'])->update($post);

        return response()->json("appointments updated successfully", 200);
    }

    public function delete(Request $request, $id)
    {
        \App\Models\Appointments::where("id", $id)->delete();

        $request->session()->flash('success', "Appointments Deleted Successfully");

        return redirect()->route('appointments-index');
    }

    public function show($id)
    {
        // Find the appointment by ID
        $appointment = \App\Models\Appointments::findOrFail($id);

        // Return the view with the appointment data
        return view('appointments.show', compact('appointment'));
    }


}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SlotsController extends Controller
{
    public function index(){
        $slots = \App\Models\Slots::all();
        return view("slots.index",compact("slots"));
    }
    
    public function create() {
       
        return view("slots.create");
        // return view("slots");
    }

    public function store(Request $request) {
        $post = $request->all();
    
        $start_time = strtotime('10:00');
        $end_time = strtotime('20:00');
    
        // Convert hours to seconds
        $slot_duration = (int) $post['meeting_hours'] * 3600; // hours to seconds
        $gap_duration = (int) $post['gap_time'] * 60; // minutes to seconds
    
        // Loop through each interval
        $current_time = $start_time;
        while ($current_time <= $end_time) {
            // Format the time
            $slot_start = date('H:i', $current_time);
            
            // Calculate end of the slot
            $slot_end = date('H:i', $current_time + $slot_duration - 60); // Subtract 60 seconds for accurate end time
    
            $post['start_time'] = $slot_start;
            $post['end_time'] = $slot_end;
            
            \App\Models\Slots::create($post);
    
            // Move to the start time of the next slot
            $current_time += $slot_duration + $gap_duration;
        }
    
        return redirect()->route('slots-index');
    }
    
    public function edit($id) {
        $slots = \App\Models\Slots::find($id);
        return view("slots.edit",compact("slots"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Slots::where('id',$post['id'])->update($post);

      return  response()->json("slots updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Slots::where("id", $id)->delete();
        
        $request->session()->flash('success', "Slots Deleted Successfully");

        return redirect()->route('slots-index');
    }
}

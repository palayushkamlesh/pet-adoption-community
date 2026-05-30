<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Pets;
use App\Models\Adoptions;
use App\Models\Comments;
use App\Models\Appointments;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade as PDF;

class DashboardsController extends Controller
{

    

    public function index(){
        $dashboards = \App\Models\Dashboards::all();
//-----------------------------pet listed,new uer---------------------------------
        // Count total pets listed
        $totalPets = Pets::count();

        // Count total adoptions
        $totalAdoptions = Adoptions::count();

        // Count pending adoptions (assuming you have a 'status' field in the adoptions table)
        $pendingAdoptions = Adoptions::where('status', 'pending')->count();

        // Count total users
        $totalUsers = Users::count();

        // Count new users this month
        $newUsersThisMonth = Users::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->count();
//----------------------recent activity--------------------------------
$latestAdoptions = Adoptions::latest()->take(5)->get(); // Get 5 latest adoptions
$newUsers = Users::latest()->take(5)->get();            // Get 5 latest users
$recentComments = Comments::latest()->take(5)->get();   // Get 5 latest comments


//-----------------------appointment activity---------------------------
$upcomingAppointments = Appointments::where('date', '>', Carbon::now())
                                           ->where('status', 'confirmed')
                                           ->orderBy('date', 'asc')
                                           ->with(['users', 'pets', 'slots']) // Eager load related models
                                           ->take(5)
                                           ->get();

        // Appointment requests (pending status)
        $appointmentRequests = Appointments::where('status', 'pending')
                                          ->orderBy('created_at', 'desc')
                                          ->with(['users', 'pets', 'slots'])
                                          ->take(5)
                                          ->get();

        // Recently canceled appointments
        $canceledAppointments = Appointments::where('status', 'canceled')
                                           ->orderBy('updated_at', 'desc')
                                           ->with(['users', 'pets', 'slots'])
                                           ->take(5)
                                           ->get();
        return view('dashboards.index', compact(
            'totalPets',
            'totalAdoptions',
            'pendingAdoptions',
            'totalUsers',
            'newUsersThisMonth',
            'latestAdoptions',
            'newUsers',
            'recentComments',
            'upcomingAppointments', 'appointmentRequests', 'canceledAppointments'
        ));

        
        
        
    }

    // public function cancelAppointment($id)
    // {
    //     $appointment = Appointments::findOrFail($id);
    //     $appointment->status = 'canceled';
    //     $appointment->save();

    //     return redirect()->route('dashboards.index')->with('status', 'Appointment canceled successfully.');
    // }
    public function cancelAppointmentRequest($id)
{
    $appointment = Appointments::findOrFail($id);
    $appointment->status = 'canceled';
    $appointment->save();

    return redirect()->route('dashboards-index')->with('status', 'Appointment request canceled successfully.');
}


// chart diagram -----------------------------------------

public function dashboard()
{
    // $monthlyAdoptions = Appointments::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
    //                                ->whereYear('created_at', Carbon::now()->year)
    //                                ->where('status', 'confirmed')
    //                                ->groupBy('month')
    //                                ->orderBy('month')
    //                                ->get();

    // $months = $monthlyAdoptions->pluck('month')->map(function ($month) {
    //     return Carbon::createFromDate(null, $month, 1)->format('F'); // Convert month numbers to names
    // });
    // $totals = $monthlyAdoptions->pluck('total');

    // // Comment out or remove this line after testing
    // // dd($months, $totals);

    // return view('dashboards.index', compact('months', 'totals'));
}

 //---------------------------------------------------------------------------------   

    public function store(Request $request) {
        $post = $request->all();
        \App\Models\Dashboards::create($post);
      return  response()->json("dashboards created successfully",200);
    }














    // public function downloadPdf()
    // {
    //     $data = [
    //         'totalPets' => Pets::count(),
    //         'totalAdoptions' => Adoptions::count(),
    //         'pendingAdoptions' => Adoptions::where('status', 'pending')->count(),
    //         'totalUsers' => Users::count(),
    //         'newUsersThisMonth' => Users::whereMonth('created_at', Carbon::now()->month)
    //                                     ->whereYear('created_at', Carbon::now()->year)
    //                                     ->count(),
    //         'latestAdoptions' => Adoptions::latest()->take(5)->get(),
    //         'newUsers' => Users::latest()->take(5)->get(),
    //         'recentComments' => Comments::latest()->take(5)->get(),
    //         'upcomingAppointments' => Appointments::where('date', '>', Carbon::now())
    //                                               ->where('status', 'confirmed')
    //                                               ->orderBy('date', 'asc')
    //                                               ->with(['users', 'pets', 'slots'])
    //                                               ->take(5)
    //                                               ->get(),
    //         'appointmentRequests' => Appointments::where('status', 'pending')
    //                                              ->orderBy('created_at', 'desc')
    //                                              ->with(['users', 'pets', 'slots'])
    //                                              ->take(5)
    //                                              ->get(),
    //         'canceledAppointments' => Appointments::where('status', 'canceled')
    //                                               ->orderBy('updated_at', 'desc')
    //                                               ->with(['users', 'pets', 'slots'])
    //                                               ->take(5)
    //                                               ->get(),
    //     ];

    //     $pdf = PDF::loadView('dashboards.pdf', $data);
    //     return $pdf->download('dashboard.pdf');
    // }
     
}

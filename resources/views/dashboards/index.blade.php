@extends('layouts.master')
@section('styles')
@endsection
@section('content')
    <div class="card">
        @if (Session::get('success'))
            <div class="alert alert-success bg-success text-light border-0 alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif

       <!-- resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
   
    <h1>Admin Dashboard</h1>
    {{-- <a href="{{ route('dashboards.pdf.download') }}" class="btn btn-primary" style="padding: 10px 20px; color: white; background-color: #007bff; text-decoration: none; border-radius: 5px;">
        Download PDF
    </a> --}}
    <div class="d-flex">
      
    </div>
    <div class="row mt-4">

        <!-- Total Pets Listed -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Pets Listed</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalPets }}</h5>
                </div>
            </div>
        </div>

        <!-- Total Adoptions -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Adoptions</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalAdoptions }}</h5>
                </div>
            </div>
        </div>

        <!-- Pending Adoptions -->
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Pending Adoptions</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $pendingAdoptions }}</h5>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-header">Total Users</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalUsers }}</h5>
                </div>
            </div>
        </div>

        <!-- New Users This Month -->
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">New Users This Month</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $newUsersThisMonth }}</h5>
                </div>
            </div>
        </div>
        <div>
             <!-- Recent Activity Section -->
    <h2 class="mt-5">Recent Activity</h2>
    <div class="row mt-4">
        
        <!-- Latest Adoptions -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Latest Adoptions</div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($latestAdoptions as $adoption)
                            <li class="list-group-item">
                                <strong>{{ $adoption->users->name }}</strong> adopted 
                                <em>{{ $adoption->pets->name }}</em> on {{ $adoption->created_at->format('M d, Y') }}
                            </li>
                        @empty
                            <li class="list-group-item">No recent adoptions</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- New Users -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">New Users</div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($newUsers as $user)
                            <li class="list-group-item">
                                <strong>{{ $user->name }}</strong> joined on {{ $user->created_at->format('M d, Y') }}
                            </li>
                        @empty
                            <li class="list-group-item">No new users</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Recent Comments</div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($recentComments as $comment)
                            <li class="list-group-item">
                                <strong>{{ $comment->users->name }}</strong> commented: 
                                <em>"{{ Str::limit($comment->content, 50) }}"</em>
                                <br><small>{{ $comment->created_at->format('M d, Y H:i') }}</small>
                            </li>
                        @empty
                            <li class="list-group-item">No recent comments</li>
                        @endforelse
                    </ul>
        </div>

        <div>
             <!-- Upcoming Appointments -->
             <h2 class="mt-4">Upcoming Appointments</h2>
             <ul class="list-group">
                 @forelse($upcomingAppointments as $appointment)
                     <li class="list-group-item">
                         <strong>{{ $appointment->users->name }}</strong> has an appointment with 
                         <strong>{{ $appointment->pets->name }}</strong> on {{ $appointment->date->format('M d, Y H:i') }}
                         in slot {{ $appointment->slots->time }}
                     </li>
                 @empty
                     <li class="list-group-item">No upcoming appointments</li>
                 @endforelse
             </ul>
         
             <!-- Appointment Requests -->
             <h2 class="mt-4">Appointment Requests</h2>
             <ul class="list-group">
                 @forelse($appointmentRequests as $appointment)
                     <li class="list-group-item">
                         <strong>{{ $appointment->users->name }}</strong> requested an appointment for 
                         <strong>{{ $appointment->pets->name }}</strong> on {{ $appointment->date->format('M d, Y') }} at slots {{ $appointment->slots->time }}
                         {{-- <form action="{{ route('dashboards-index', $appointment->id) }}" method="POST" class="d-inline-block float-end">
                             @csrf
                             <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                         </form> --}}
                         <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST" class="d-inline-block float-end">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                        </form>
                        
                     </li>
                 @empty
                     <li class="list-group-item">No new appointment requests</li>
                 @endforelse
             </ul>
         
             <!-- Recently Canceled Appointments -->
             <h2 class="mt-4">Recently Canceled Appointments</h2>
             <ul class="list-group">
                 @forelse($canceledAppointments as $appointment)
                     <li class="list-group-item">
                         <strong>{{ $appointment->users->name }}</strong> - Appointment for 
                         <strong>{{ $appointment->pets->name }}</strong> was canceled on {{ $appointment->updated_at->format('M d, Y H:i') }}
                     </li>
                 @empty
                     <li class="list-group-item">No recently canceled appointments</li>
                 @endforelse
             </ul>
</div>
{{----------------------------------------------- diagrammm ----------------------------------------------------------------}}
{{-- <div>
    <div class="container">
        <h2>Adoption Trends</h2>
        <canvas id="adoptionChart"></canvas>
    </div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('adoptionChart').getContext('2d');
        const adoptionChart = new Chart(ctx, {
            type: 'bar', // You can change this to 'line', 'pie', etc.
            data: {
                labels: @json($months), // Use month names for labels
                datasets: [{
                    label: 'Monthly Adoptions',
                    data: @json($totals), // Total adoptions for each month
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endsection

</div> --}}

</body>
</html>

    </div>
@endsection
@section('scripts')
@endsection

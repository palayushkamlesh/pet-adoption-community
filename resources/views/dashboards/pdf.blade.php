{{-- <!DOCTYPE html>
<html>
<head>
    <title>Dashboard Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f4f4f4; text-align: left; }
        h1, h2 { text-align: center; }
    </style>
</head>
<body>
    <h1>Dashboard Report</h1>

    <h2>Summary</h2>
    <p>Total Pets Listed: {{ $totalPets }}</p>
    <p>Total Adoptions: {{ $totalAdoptions }}</p>
    <p>Pending Adoptions: {{ $pendingAdoptions }}</p>
    <p>Total Users: {{ $totalUsers }}</p>
    <p>New Users This Month: {{ $newUsersThisMonth }}</p>

    <h2>Recent Activity</h2>
    <h3>Latest Adoptions</h3>
    <ul>
        @foreach ($latestAdoptions as $adoption)
            <li>{{ $adoption->id }} - {{ $adoption->created_at }}</li>
        @endforeach
    </ul>

    <h3>Recent Comments</h3>
    <ul>
        @foreach ($recentComments as $comment)
            <li>{{ $comment->content }}</li>
        @endforeach
    </ul>

    <h2>Appointments</h2>
    <h3>Upcoming Appointments</h3>
    <ul>
        @foreach ($upcomingAppointments as $appointment)
            <li>{{ $appointment->date }} - {{ $appointment->status }}</li>
        @endforeach
    </ul>

    <h3>Appointment Requests</h3>
    <ul>
        @foreach ($appointmentRequests as $request)
            <li>{{ $request->id }} - {{ $request->status }}</li>
        @endforeach
    </ul>

    <h3>Canceled Appointments</h3>
    <ul>
        @foreach ($canceledAppointments as $canceled)
            <li>{{ $canceled->id }} - {{ $canceled->status }}</li>
        @endforeach
    </ul>
</body>
</html> --}}

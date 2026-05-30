@extends('layouts.master')
@section('styles')
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Appointment Details</h4>
        <a href="{{route('appointments-index')}}" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <th>ID</th>
                <td>{{ $appointment->id }}</td>
            </tr>
            <tr>
                <th>Users</th>
                <td>{{ $appointment->users->name }}</td>
            </tr>
            <tr>
                <th>Pets</th>
                <td>{{ $appointment->pets->name }}</td>
            </tr>
            <tr>
                <th>Start Time</th>
                <td>{{ $appointment->slots->start_time }}</td>
            </tr>
            <tr>
                <th>End Time</th>
                <td>{{ $appointment->slots->end_time }}</td>
            </tr>
            <tr>
                <th>STATUS</th>
                <td>{{ $appointment->status }}</td>
            </tr>
           
        </table>
    </div>
</div>
@endsection

@section('scripts')
@endsection

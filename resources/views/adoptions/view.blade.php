@extends('layouts.master')
@section('styles')
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Adoption Details</h4>
        <a href="{{ route('adoptions-index') }}" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <table class="table">
            <!-- Adoption ID -->
            <tr>
                <th>ID</th>
                <td>{{ $adoptions->id }}</td>
            </tr>
            
            <!-- Adopter's Information -->
            <tr>
                <th>Adopter</th>
                <td>{{ $adoptions->users->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $adoptions->users->email }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $adoptions->users->phone }}</td>
            </tr>
            
            <!-- Pet's Information -->
            <tr>
                <th>Pet Name</th>
                <td>{{ $adoptions->pets->name }}</td>
            </tr>
            <tr>
                <th>Breed</th>
                <td>{{ $adoptions->pets->breed }}</td>
            </tr>
            <tr>
                <th>Pet Type</th>
                <td>{{ $adoptions->petTypes->name }}</td>           
            </tr>
            <tr>
                <th>Age</th>
                <td>{{ $adoptions->pets->age }} years</td>
            </tr>
            <tr>
                <th>Size</th>
                <td>{{ ucfirst($adoptions->pets->size) }}</td>
            </tr>
            <tr>
                <th>Color</th>
                <td>{{ $adoptions->pets->color }}</td>
            </tr>

            <!-- Adoption Details -->
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($adoptions->status) }}</td>
            </tr>
            <tr>
                <th>Adoption Date</th>
                <td>{{ $adoptions->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <th>Additional Notes</th>
                <td>{{ $adoptions->notes }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection

@section('scripts')
@endsection

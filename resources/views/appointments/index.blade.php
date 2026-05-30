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

<div class="card">
    <div class="card-header">
        <a href="{{route('appointments-create')}}" class="btn btn-primary">Add Appointments</a>
        {{-- <a href="{{route('appointments-viewpage')}}" class="btn btn-primary">View</a> --}}
    </div>
    <div class="card-body">
    <table class="table" style="display: inline-block; overflow: auto;">
        <thead>
            <tr>
                <th>ID</th>
                <th>USERS</th>
                <th>PETS</th>
                <th>DATE</th>
                <th>START TIME</th>
                <th>END TIME</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->users->name }}</td>
                    <td>{{ $item->pets->name }}</td>
                    <td>{{ $item->date }}</td>
                    <td>{{ $item->slots->start_time }}</td>
                    <td>{{ $item->slots->end_time }}</td>
                    <td>{{ $item->status }}</td>
                    <td>
                        <a href="{{ route('appointments-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                        <a href="{{ route('appointments-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>
                        <a href="{{ route('appointments-view', ['id' => $item->id]) }}" ><i class="bx bxs-show"></i></a>
                    </td>

                    <!-- In your existing Blade view -->

{{-- <td>
    <a href="{{ route('appointments-view', ['id' => $item->id]) }}" class="btn btn-primary">View</a>
</td> --}}

                    
                </tr>
            @endforeach
        </tbody>
    </table>

    </div>
</div>
@endsection
@section('scripts')
@endsection

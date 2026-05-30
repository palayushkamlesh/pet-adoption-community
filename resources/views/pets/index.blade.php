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

        <div class="card-header">
            <a href="{{ route('pets-create') }}" class="btn btn-primary">Add Pets</a>
        </div>
        <div class="card-body">


            <table class="table" style="display: inline-block; overflow: auto;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PET_TYPE</th>
                        <th>NAME</th>
                        <th>BREED</th>
                        <th>AGE</th>
                        <th>SIZE</th>
                        <th>COLOR</th>
                        <th>DESCRIPTION</th>
                        <th>PHOTO</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pets as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->petype->name }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->breed }}</td>
                            <td>{{ $item->age }}</td>
                            <td>{{ $item->size }}</td>
                            <td>{{ $item->color }}</td>
                            <td>{{ $item->description }}</td>
                            {{-- <td>{{ $item->photo_url }}</td> --}}
                            <td> <img height="50" src="{{asset('images/'. $item->photo_url)}}" alt=""></td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <a href="{{ route('pets-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('pets-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@endsection
@section('scripts')
@endsection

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
            <a href="{{ route('adoptions-create') }}" class="btn btn-primary">Add Adoptions</a>
        </div>
        <div class="card-body">


            <table class="table" style="display: inline-block; overflow: auto;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PET NAME</th>
                        <th>ADOPTER(USER)</th>
                        <th>STATUS</th>
                        <th>ADOPTION DATE</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($adoptions as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->pets->name }}</td>
                            <td>{{ $item->users->name }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->adoption_date ? $item->adoption_date->format('d-m-Y') : 'N/A' }}</td>
                            <td>
                                <a href="{{ route('adoptions-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('adoptions-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>
                                <a href="{{ route('adoptions-view', ['id' => $item->id]) }}" ><i class="bx bxs-show"></i></a>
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

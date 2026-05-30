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
            <a href="{{ route('comments-create') }}" class="btn btn-primary">Add Comments</a>
        </div>
        <div class="card-body">


            <table class="table" style="display: inline-block; overflow: auto;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PET NAME</th>
                        <th>USER NAME</th>
                        <th>COMMENT</th>
                        <th>RATING</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comments as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->pets->name }}</td>
                            <td>{{ $item->users->name }}</td>
                            <td>{{ $item->comment }}</td>
                            <td>{{ $item->rating }}</td>
                            <td>
                                {{-- <a href="{{ route('comments-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('comments-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a> --}}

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

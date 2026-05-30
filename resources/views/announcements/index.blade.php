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
            <a href="{{ route('announcements-create') }}" class="btn btn-primary">Add Announcements</a>
        </div>
        <div class="card-body">


            <table class="table" style="display: inline-block; overflow: auto;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TITLE</th>
                        <th>CONTENT</th>
                        <th>IMAGE</th>
                        <th>STATUS</th>
                        <th>CREATED BY</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($announcements as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->content }}</td>
                            <td> <img height="50" src="{{asset('images/'. $item->image_url)}}" alt=""></td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->users->name }}</td>
                            {{-- <td>{{ $item->created_by }}</td> --}}
                            <td>
                                <a href="{{ route('announcements-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('announcements-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>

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

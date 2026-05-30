@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-header">
        <a href="{{ route('messages-create') }}" class="btn btn-primary float-right">Message</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table" style="display: inline-block; overflow: auto;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($messages as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->message }}</td>
                        <td>
                            {{-- <a href="{{ route('messages-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                            <a href="{{ route('messages-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a> --}}

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

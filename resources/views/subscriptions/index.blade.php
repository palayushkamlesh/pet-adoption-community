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
            <a href="{{ route('subscriptions-create') }}" class="btn btn-primary">Add Subscriptions</a>
        </div>
        <div class="card-body">


            <table class="table" style="display: inline-block; overflow: auto;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>USER</th>
                        <th>PLAN</th>
                        <th>START DATE</th>
                        <th>END DATE</th>
                        <th>STATUS</th>
                        <th>PAYMENT</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subscriptions as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->users->name }}</td>
                            <td>{{ $item->plans->name }}</td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->payments->name }}</td>
                            <td>
                                <a href="{{ route('subscriptions-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('subscriptions-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>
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

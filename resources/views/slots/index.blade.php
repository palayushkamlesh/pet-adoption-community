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
            <a href="{{ route('slots-create') }}" class="btn btn-primary">Add Slots</a>
        </div>
        <div class="card-body">


            <table class="table" >
                <thead>
                    <tr>
                        
                        <th>ID</th>
                        <th>DAY</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                        <th>MEETING GAP</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($slots as $item)
                        <tr>
                
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->day }}</td>
                            <td>{{ $item->start_time }}</td>
                            <td>{{ $item->end_time }}</td>
                            <td>{{ $item->gap_time }}</td>
                            <td>
                                <a href="{{ route('slots-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                                <a href="{{ route('slots-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>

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

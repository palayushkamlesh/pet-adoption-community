@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Adoptions-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('adoptions-store')}}" method="post" enctype="multipart/form-data"> 
        @csrf

      <div class="col-6">
        <label for="pet_id" class="form-label">Pet</label>
        <select name="pet_id" id="pet_id" class="form-control">
            @foreach ($pets as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

      <div class="col-6">
        <label for="user_id" class="form-label">User</label>
        <select name="user_id" id="users_id" class="form-control">
            @foreach ($users as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Status </label>
        <select name="status" class="form-control" id="status">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Adoption Date </label>
        <input type="date" name="adoption_date" class="form-control" id="exampleFormControlInput1" placeholder="dd/mm/yy">
      </div>

        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add adoption</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
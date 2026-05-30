@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Adoptions-Edit</h5>

<form action="{{route('adoptions-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$adoptions->id}}" >

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Pet Name</label>
    <input type="text" name="pet_id"  value="{{$adoptions->pet_id}}" placeholder="Your Thought!">
</div>

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">User Name</label>
    <input type="text" name="user_id"  value="{{$adoptions->user_id}}" placeholder="Your Thought!">
 </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Status</label>
    <select name="status" class="form-control" id="status">
        <option value="pending">Pending</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
    </select>
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Adoption Date</label>
    <input type="date" name="adoption_date"  value="{{$adoptions->adoption_date}}" placeholder="dd/mm/yy">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update adoptions</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
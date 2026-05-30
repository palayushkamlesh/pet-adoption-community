@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Comments-Edit</h5>

<form action="{{route('comments-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$comments->id}}" >

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Pet Name</label>
    <input type="text" name="pet_id"  value="{{$comments->pet_id}}" placeholder="Your Thought!">
</div>

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">User Name</label>
    <input type="text" name="user_id"  value="{{$comments->user_id}}" placeholder="Your Thought!">
 </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Comment</label>
    <input type="text" name="comment"  value="{{$comments->comment}}" placeholder="Your Thought!">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Rating</label>
    <input type="float" name="rating"  value="{{$comments->rating}}" placeholder="*****">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update comments</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
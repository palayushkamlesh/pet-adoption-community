@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Slots-Edit</h5>

<form action="{{route('slots-update')}}" method="post" >
    @csrf
        <input type="hidden" name="id"  value="{{$slots->id}}" >
  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Day</label>
    <input type="text" name="day"  value="{{$slots->day}}" placeholder="Monday">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Start Time</label>
    <input type="text" name="start_time"  value="{{$slots->start_time}}" placeholder="2023-10-14T22:11:20+0000">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">End Time</label>
    <input type="text" name="end_time"  value="{{$slots->end_time}}" placeholder="2023-10-14T22:11:20+0000">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update slots</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
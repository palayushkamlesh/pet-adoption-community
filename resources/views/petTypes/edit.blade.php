@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Pet Types-Edit</h5>

<form action="{{route('petTypes-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$petTypes->id}}" >

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">name </label>
    <input type="text" name="name"  value="{{$petTypes->status}}" placeholder="Varieties">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update pet Types</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
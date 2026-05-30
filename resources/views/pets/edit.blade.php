@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Pets-Edit</h5>

<form action="{{route('pets-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$pets->id}}" >
  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Name</label>
    <input type="text" name="name"  value="{{$pets->name}}" placeholder="Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Breed </label>
    <input type="text" name="breed"  value="{{$pets->breed}}" placeholder="German Shepherd">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Age</label>
    <input type="number" name="age"  value="{{$pets->age}}" placeholder="5">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Size</label>
    <select name="size" class="form-control">
        <option value="small">Small</option>
        <option value="medium">Medium</option>
        <option value="big">Big</option>
    </select>
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Color </label>
    <input type="color" name="color"  value="{{$pets->color}}" placeholder="Black-White">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Description </label>
    <input type="text" name="description"  value="{{$pets->description}}" placeholder="Nice!">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Image </label>
    <input type="file" name="photo_url"  value="{{$pets->photo_url}}" placeholder="Jpg.format">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Status </label>
    <input type="text" name="status"  value="{{$pets->status}}" placeholder="available">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update pets</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
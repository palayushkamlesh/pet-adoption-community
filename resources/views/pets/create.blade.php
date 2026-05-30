@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Pets-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('pets-store')}}" method="post" enctype="multipart/form-data"> 
        @csrf

        <div class="col-12">
          <label for="exampleFormControlInput1" class="form-label">Pet Type</label>
          <select name="pet_types_id" id="" class="form-control" >
              @foreach ($petTypes as $item)
                  <option value="{{ $item->id }}">{{ $item->name }}</option>
              @endforeach
          </select>
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="Name">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Breed </label>
        <input type="text" name="breed" class="form-control" id="exampleFormControlInput1" placeholder="German Shepherd">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Age </label>
        <input type="number" name="age" class="form-control" id="exampleFormControlInput1" placeholder="5">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Size </label>
        <select name="size" class="form-control">
            <option value="small">Small</option>
            <option value="medium">Medium</option>
            <option value="big">Big</option>
        </select>
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Color </label>
        <input type="color" name="color" class="form-control" id="exampleFormControlInput1" placeholder="">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Description </label>
        <input type="text" name="description" class="form-control" id="exampleFormControlInput1" placeholder="Nice!">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Image</label>
        <input type="file" name="photo_url" class="form-control" id="exampleFormControlInput1" placeholder="Image">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Status </label>
        <input type="text" name="status" class="form-control" id="exampleFormControlInput1" placeholder="Pending">
      </div>



    
        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add pets</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
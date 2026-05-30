@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Comments-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('comments-store')}}" method="post" enctype="multipart/form-data"> 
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
        <label for="exampleFormControlInput1" class="form-label">Comment</label>
        <input type="text" name="comment" class="form-control" id="exampleFormControlInput1" placeholder="your thoughts!">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Rating </label>
        <input type="float" name="rating" class="form-control" id="exampleFormControlInput1" placeholder="*****">
      </div>

        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add comment</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
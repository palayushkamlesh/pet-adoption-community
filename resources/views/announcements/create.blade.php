@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Announcements-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('announcements-store')}}" method="post" enctype="multipart/form-data"> 
        @csrf

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Title</label>
        <input type="text" name="title" class="form-co00`   ntrol" id="exampleFormControlInput1" placeholder="Title">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Content </label>
        <input type="text" name="content" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Image</label>
        <input type="file" name="image_url" class="form-control" id="exampleFormControlInput1" placeholder="Image">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Status </label>
        <select name="size" class="form-control">
            <option value="draft">draft</option>
            <option value="published">published</option>
        </select>
      </div>

      {{-- <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Created By </label>
        <input type="text" name="phone" class="form-control" id="exampleFormControlInput1" placeholder="+91 ********">
      </div> --}}

      <div class="col-6">
        <label for="user_id" class="form-label">Created By</label>
        <select name="created_by" id="created_by" class="form-control">
            @foreach ($users as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

    
        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add announcements</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
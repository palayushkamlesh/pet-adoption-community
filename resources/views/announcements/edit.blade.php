@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Announcements-Edit</h5>

<form action="{{route('announcements-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$announcements->id}}" >

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Title</label>
    <input type="text" name="title"  value="{{$announcements->title}}" placeholder="Title!">
</div>

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Content</label>
    <input type="text" name="content"  value="{{$announcements->content}}" placeholder="content">
</div>

<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Image </label>
    <input type="file" name="image_url"  value="{{$announcements->image_url}}" placeholder="Jpg.format">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Status</label>
    <input type="text" name="status"  value="{{$announcements->status}}" placeholder="content">
</div>

<<div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Created By</label>
    <input type="text" name="created_by"  value="{{$announcements->created_by}}" placeholder="Creator Name">
</div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update announcements</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
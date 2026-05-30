@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Create New Message</h5>

      <!-- Vertical Form -->
      <form action="{{ route('messages-store') }}" method="POST">
        @csrf

        <div class="col-12">
          <label for="exampleFormControlInput1" class="form-label">Name </label>
          <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="Name">
        </div>

        <div class="col-12">
          <label for="exampleFormControlInput1" class="form-label">Email </label>
          <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        </div>

        <!-- Message Content -->
        <div class="col-12">
          <label for="content" class="form-label">Message</label>
          <textarea name="message" class="form-control" id="message" rows="4" placeholder="Enter your message"></textarea>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary">Create Message</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>

@endsection
@section('scripts')
@endsection

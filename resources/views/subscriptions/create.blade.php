@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Subscriptions-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('subscriptions-store')}}" method="post"> 
        @csrf

      <div class="col-6">
        <label for="user_id" class="form-label">User</label>
        <select name="user_id" id="user_id" class="form-control">
            @foreach ($users as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-6">
        <label for="pet_id" class="form-label">Plan</label>
        <select name="plan_id" id="plan_id" class="form-control">
            @foreach ($plans as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Start Date </label>
        <input type="date" name="start_date" class="form-control" id="exampleFormControlInput1" placeholder="dd/mm/yy">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">End Date </label>
        <input type="date" name="end_date" class="form-control" id="exampleFormControlInput1" placeholder="dd/mm/yy">
      </div>

      <div class="col-12">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-control">
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="canceled" {{ old('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
            <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Expired</option>
        </select>
    </div>
    
    <div class="col-6">
        <label for="payment_id" class="form-label">Payment</label>
        <select name="payment_id" id="payment_id" class="form-control">
            @foreach ($payments as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>

        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add adoption</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
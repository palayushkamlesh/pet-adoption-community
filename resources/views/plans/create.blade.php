@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Plans-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('plans-store')}}" method="post" > 
        @csrf

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="Plan Name">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Price </label>
        <input type="float" name="price" class="form-control" id="exampleFormControlInput1" placeholder="$$$">
      </div>

      <div class="col-12">
        <label for="billing_cycle" class="form-label">Billing Cycle</label>
        <select name="billing_cycle" id="billing_cycle" class="form-control">
            <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>Monthly</option>
            <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
            <option value="biannual" {{ old('billing_cycle') == 'biannual' ? 'selected' : '' }}>Biannual</option>
            <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>Yearly</option>
        </select>
    </div>    

        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add plans</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
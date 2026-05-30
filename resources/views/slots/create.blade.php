- @extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Slots-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('slots-store')}}" method="post" > 
        @csrf

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Day</label>
        <input type="text" name="day" class="form-control" id="exampleFormControlInput1" placeholder="Monday">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Meeting Hours</label>
        <input type="text" name="meeting_hours" class="form-control" id="exampleFormControlInput1" placeholder="2023-10-14T22:11:20+0000">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Gap Time</label>
        <input type="text" name="gap_time" class="form-control" id="exampleFormControlInput1" placeholder="2023-10-14T22:11:20+0000">
      </div>
    
        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add slots</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form>

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection --}}
    

{{-------------------------------------------------------------------------------------------------}}

{{-- @extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Slots-Create</h5>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('slots-store') }}" method="post">
            @csrf

            <div class="col-12">
                <label for="day" class="form-label">Day</label>
                <input type="text" name="day" class="form-control" id="day" placeholder="Monday">
            </div>

            <div class="col-12">
                <label for="start_time" class="form-label">Starting HR</label>
                <input type="time" name="start_time" class="form-control" id="start_time" oninput="updateEndTime()">
            </div>

            <div class="col-12">
                <label for="end_time" class="form-label">Ending HR</label>
                <input type="time" name="end_time" class="form-control" id="end_time">
            </div>

            <div class="col-12">
                <label for="gap_time" class="form-label">Gap Time (in minutes)</label>
                <input type="number" name="gap_time" class="form-control" id="gap_time" value="60" placeholder="15">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-md" name="submit">Add Slots</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>

    </div>
</div>

<script>
    function updateEndTime() {
        var startTime = document.getElementById('start_time').value;
        var gapTime = parseInt(document.getElementById('gap_time').value);

        if (startTime) {
            var startTimeParts = startTime.split(':');
            var startHours = parseInt(startTimeParts[0]);
            var startMinutes = parseInt(startTimeParts[1]);

            var totalStartMinutes = startHours * 60 + startMinutes;
            var totalEndMinutes = totalStartMinutes + gapTime;

            var endHours = Math.floor(totalEndMinutes / 60) % 24; 
            var endMinutes = totalEndMinutes % 60;

            var formattedEndHours = ('0' + endHours).slice(-2);
            var formattedEndMinutes = ('0' + endMinutes).slice(-2);

            var formattedEndTime = `${formattedEndHours}:${formattedEndMinutes}`;
            document.getElementById('end_time').value = formattedEndTime;
        }
    }
</script>

@endsection --}}

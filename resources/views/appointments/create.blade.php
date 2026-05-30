@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Appointments - Create</h5>
        <!-- Appointment Creation Form -->
        <form action="{{ route('appointments-store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">

                <div class="col-6">
                    <label for="users_id" class="form-label">Users</label>
                    <select name="users_id" id="users_id" class="form-control">
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
    
                <div class="col-6">
                    <label for="doctors_id" class="form-label">Pets</label>
                    <select name="pets_id" id="doctors_id" class="form-control">
                        @foreach ($pets as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
    
                <div class="col-4">
                    <label for="date" class="form-label">Appointment Date</label>
                    <input type="date" name="date" class="form-control" id="date" required 
                           value="{{ $selectedDate ?? '' }}">
                </div>
    
                <div class="col-4">
                    <label for="slots_id" class="form-label">Start Time</label>
                    <select name="slots_id" id="slots_id" class="form-control">
                        {{-- @foreach ($slots as $item)
                            <option value="{{ $item->id }}">{{ $item->start_time }}</option>
                        @endforeach --}}
                    </select>
                </div>
    
                <div class="col-4">
                    <label for="slots_id_end" class="form-label">End Time</label>
                    <select name="slots_id_end" id="slots_id_end" class="form-control">
                        {{-- @foreach ($slots as $item)
                            <option value="{{ $item->id }}">{{ $item->end_time }}</option>
                        @endforeach --}}
                    </select>
                </div>

                <div class="col-12">
                    <label for="exampleFormControlInput1" class="form-label">Status</label>
                    <input type="text" name="status" class="form-co00`   ntrol" id="exampleFormControlInput1" placeholder="Status">
                  </div>
    
    
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-md" name="submit">Add Appointment</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </div>
        </form>
        <!-- Vertical Form -->

    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('#date').on('change',function(){
        $.ajax({
            type: "get",
            url: "/slots-by-date/"+$(this).val(),
            success: function (response) {
                console.log(response);
                var html="";
                response.slots.forEach(element => {
                    html += '<option value="'+element.id+'">'+element.start_time+'</option>'
                });

                $('#slots_id').html(html);

                html="";
                response.slots.forEach(element => {
                    html += '<option value="'+element.id+'">'+element.end_time+'</option>'
                });
                $('#slots_id_end').html(html);
            }
        });
    });
});
// Optional: You can add more JS here to dynamically fetch slots via AJAX based on date selection.
</script>
@endsection







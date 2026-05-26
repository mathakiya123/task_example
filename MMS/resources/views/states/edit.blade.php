@extends('layout.app')

@section('content')

<div class="container">

<div class="card mt-4">

<div class="card-header">

<h3>Edit State</h3>

</div>

<div class="card-body">

<form action="{{ route('states.update', $state->id) }}"
      method="POST">

@csrf
@method('PUT')

<!-- Country -->

<div class="mb-3">

<label class="form-label">

Country

</label>

<select name="country_id"
        id="country"
        class="form-control">

@foreach($countries as $country)

<option value="{{ $country->id }}"
{{ $state->country_id == $country->id ? 'selected' : '' }}>

{{ $country->country }}

</option>

@endforeach

</select>

</div>

<!-- State -->

<div class="mb-3">

<label class="form-label">

State

</label>

<input type="text"
       name="state"
       id="state"
       value="{{ $state->state }}"
       class="form-control">

</div>

<!-- State Code -->

<div class="mb-3">

<label class="form-label">

State Code

</label>

<input type="text"
       name="state_code"
       id="state_code"
       value="{{ $state->state_code }}"
              class="form-control">

</div>

<button class="btn btn-success">

Update State

</button>

</form>

</div>

</div>

</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

    $('#state').on('input', function(){

        var state = $(this).val().trim();

        var words = state.split(" ");

        var code = '';

        // Multiple Word

        if(words.length > 1)
        {
            words.forEach(function(word){

                if(word.length > 0)
                {
                    code += word.charAt(0);
                }

            });
        }
        else
        {
            // Single Word

            code = state.substring(0,2);
        }

        // Uppercase

        $('#state_code').val(
            code.toUpperCase()
        );

    });

});

</script>
@endsection
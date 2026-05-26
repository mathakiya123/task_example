@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header">

            <h3>Add State</h3>

        </div>

        <div class="card-body">

            <form action="{{ route('states.store') }}"
                  method="POST">

                @csrf

                <!-- Country -->

                <div class="mb-3">

                    <label class="form-label">

                        Country

                    </label>

                    <select name="country_id"
                            id="country"
                            class="form-control">

                        <option value="">
                            Select Country
                        </option>

                        @foreach($countries as $country)

                        <option value="{{ $country->id }}">

                            {{ $country->country }}

                        </option>

                        @endforeach

                    </select>

                    @error('country_id')

                        <span class="text-danger">

                            {{ $message }}

                        </span>

                    @enderror

                </div>

                <!-- State -->

                <div class="mb-3">

                    <label class="form-label">

                        State

                    </label>

                    <input type="text"
                           name="state"
                           class="form-control"
                           placeholder="Enter State">

                    @error('state')

                        <span class="text-danger">

                            {{ $message }}

                        </span>

                    @enderror

                </div>

                <!-- State Code -->
<div class="mb-3">

<label class="form-label">

    State Code

</label>

<input type="text"
       name="state_code"
       id="state_code"
       class="form-control"
       placeholder="Enter State Code">

@error('state_code')

<span class="text-danger">

    {{ $message }}

</span>

@enderror

</div>

                <button class="btn btn-primary">

                    Save State

                </button>

            </form>

        </div>

    </div>

</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

    // Country Change

    $('#country').change(function(){

        var countryName = $('#country option:selected').text();

        // Only India

        if(countryName == 'India')
        {
            $('#state_code').prop('readonly', true);
        }
        else
        {
            $('#state_code').val('');
        }

    });

    // Auto Generate State Code

    $('input[name="state"]').keyup(function(){

        var state = $(this).val();

        var words = state.split(" ");

        var code = '';

        // Tamil Nadu => TN

        if(words.length > 1)
        {
            words.forEach(function(word){

                code += word.charAt(0);

            });
        }
        else
        {
            // Gujarat => GU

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
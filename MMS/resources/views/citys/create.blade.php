@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header">

            <h3>Add City</h3>

        </div>

        <div class="card-body">

            <form action="{{ route('city.store') }}"
                  method="POST">

                @csrf

                <!-- State -->

                <div class="mb-3">

                    <label>State</label>

                    <select name="state_id"
                            id="state"
                            class="form-control">

                        <option value="">
                            Select State
                        </option>

                        @foreach($states as $state)

                        <option value="{{ $state->id }}"
                                data-country="{{ $state->country->country }}"
                                data-code="{{ $state->state_code }}">

                            {{ $state->state }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- State Code -->

                <div class="mb-3">

                    <label>State Code</label>

                    <input type="text"
                           id="state_code"
                           class="form-control"
                           readonly>

                </div>

                <!-- Country -->

                <div class="mb-3">

                    <label>Country</label>

                    <input type="text"
                           id="country"
                           class="form-control"
                           readonly>

                </div>

                <!-- City -->

                <div class="mb-3">

                    <label>City</label>

                    <input type="text"
                           name="city"
                           class="form-control">

                </div>

                <button class="btn btn-primary">

                    Save City

                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$('#state').change(function(){

    var country = $(this).find(':selected').data('country');

    var code = $(this).find(':selected').data('code');

    $('#country').val(country);

    $('#state_code').val(code);

});

</script>

@endsection
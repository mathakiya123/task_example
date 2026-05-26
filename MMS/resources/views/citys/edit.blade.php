@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header">

            <h3>Edit City</h3>

        </div>

        <div class="card-body">

            <form action="{{ route('city.update', $city->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- State -->

                <div class="mb-3">

                    <label class="form-label">

                        State

                    </label>

                    <select name="state_id"
                            id="state"
                            class="form-control">

                        <option value="">
                            Select State
                        </option>

                        @foreach($states as $state)

                        <option value="{{ $state->id }}"
                            data-country="{{ $state->country->country }}"
                            data-code="{{ $state->state_code }}"
                            {{ $city->state_id == $state->id ? 'selected' : '' }}>

                            {{ $state->state }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- State Code -->

                <div class="mb-3">

                    <label class="form-label">

                        State Code

                    </label>

                    <input type="text"
                           id="state_code"
                           class="form-control"
                           readonly>

                </div>

                <!-- Country -->

                <div class="mb-3">

                    <label class="form-label">

                        Country

                    </label>

                    <input type="text"
                           id="country"
                           class="form-control"
                           readonly>

                </div>

                <!-- City -->

                <div class="mb-3">

                    <label class="form-label">

                        City

                    </label>

                    <input type="text"
                           name="city"
                           value="{{ $city->city }}"
                           class="form-control">

                </div>

                <button class="btn btn-success">

                    Update City

                </button>

            </form>

        </div>

    </div>

</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

    // page load par selected state no data show karo

    var country = $('#state').find(':selected').data('country');

    var code = $('#state').find(':selected').data('code');

    $('#country').val(country);

    $('#state_code').val(code);

    // state change par update karo

    $('#state').change(function(){

        var country = $(this).find(':selected').data('country');

        var code = $(this).find(':selected').data('code');

        $('#country').val(country);

        $('#state_code').val(code);

    });

});

</script>

@endsection
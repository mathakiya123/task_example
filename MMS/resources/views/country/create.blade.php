@extends('layout.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="text-center">Add Country</h3>

    </div>

    <div class="card-body">

        <form action="{{ route('country.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label>Country</label>

                <input type="text"
                       name="country"
                       class="form-control"
                       placeholder="Enter Country">

                @error('country')

                    <span class="text-danger">

                        {{ $message }}

                    </span>

                @enderror

            </div>

            <button class="btn btn-primary w-100">

                Save Country

            </button>

        </form>

    </div>

</div>

@endsection
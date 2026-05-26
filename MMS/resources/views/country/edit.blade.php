@extends('layout.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Edit Country</h3>

    </div>

    <div class="card-body">

        <form action="{{ route('country.update', $country->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Country</label>

                <input type="text"
                       name="country"
                       value="{{ $country->country }}"
                       class="form-control">

            </div>

            <button class="btn btn-success w-100">

                Update Country

            </button>

        </form>

    </div>

</div>

@endsection
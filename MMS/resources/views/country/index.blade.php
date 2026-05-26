@extends('layout.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h3>Country List</h3>

        <a href="{{ route('country.create') }}"
           class="btn btn-primary">

            Add Country

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <table class="table table-bordered">

            <tr>

                <th>ID</th>

                <th>Country</th>

                <th>Created By</th>

                <th>Created On</th>

                <th>Modified By</th>

                <th>Modified On</th>

                <th>Action</th>

            </tr>

            @foreach($countries as $country)

            <tr>

                <td>{{ $country->id }}</td>

                <td>{{ $country->country }}</td>

                <td>{{ $country->created_by }}</td>

                <td>{{ $country->created_at }}</td>

                <td>{{ $country->modified_by }}</td>

                <td>{{ $country->updated_at }}</td>

                <td>

                    <!-- Edit -->

                    <a href="{{ route('country.edit', $country->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <!-- Delete -->

                    <form action="{{ route('country.destroy', $country->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>

</div>

@endsection
@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header d-flex justify-content-between">

            <h3>State List</h3>

            <a href="{{ route('states.create') }}"
               class="btn btn-primary">

                Add State

            </a>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Country</th>

                        <th>State</th>

                        <th>State Code</th>

                        <th>Created By</th>

                        <th>Created On</th>

                        <th>Modified By</th>

                        <th>Modified On</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($states as $state)

                    <tr>

                        <td>{{ $state->id }}</td>

                        <td>{{ $state->country->country }}</td>

                        <td>{{ $state->state }}</td>

                        <td>{{ $state->state_code }}</td>

                        <td>{{ $state->created_by }}</td>

                        <td>{{ $state->created_at }}</td>

                        <td>{{ $state->modified_by }}</td>

                        <td>{{ $state->updated_at }}</td>

                        <td>

                            <!-- Edit -->

                            <a href="{{ route('states.edit', $state->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <!-- Delete -->

                            <form action="{{ route('states.destroy', $state->id) }}"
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

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header d-flex justify-content-between">

            <h3>City List</h3>

            <a href="{{ route('city.create') }}"
               class="btn btn-primary">

                Add City

            </a>

        </div>

        <div class="card-body">

            <!-- Success Message -->

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <!-- Table -->

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>City</th>

                        <th>State</th>

                        <th>State Code</th>

                        <th>Country</th>

                        <th>Created By</th>

                        <th>Created On</th>

                        <th>Modified By</th>

                        <th>Modified On</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($cities as $city)

                    <tr>

                        <td>

                            {{ $city->id }}

                        </td>

                        <!-- City -->

                        <td>

                            {{ $city->city }}

                        </td>

                        <!-- State -->

                        <td>

                            {{ $city->state->state }}

                        </td>

                        <!-- State Code -->

                        <td>

                            {{ $city->state->state_code }}

                        </td>

                        <!-- Country -->

                        <td>

                            {{ $city->state->country->country }}

                        </td>

                        <!-- Created By -->

                        <td>

                            {{ $city->created_by }}

                        </td>

                        <!-- Created On -->

                        <td>

                            {{ $city->created_at }}

                        </td>

                        <!-- Modified By -->

                        <td>

                            {{ $city->modified_by }}

                        </td>

                        <!-- Modified On -->

                        <td>

                            {{ $city->updated_at }}

                        </td>

                        <!-- Action -->

                        <td>

                            <!-- Edit -->

                            <a href="{{ route('city.edit', $city->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <!-- Delete -->

                            <form action="{{ route('city.destroy', $city->id) }}"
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
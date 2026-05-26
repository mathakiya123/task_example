@extends('layout.app')

@section('content')

<div class="container-fluid mt-4">

<div class="card shadow-lg border-0">

<!-- Header -->

<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

<h3 class="mb-0">

<i class="fa fa-users"></i>

Customer Management

</h3>

<a href="{{ route('customer.create') }}"
   class="btn btn-success">

<i class="fa fa-plus"></i>

Add Customer

</a>

</div>

<div class="card-body">

<!-- Success Message -->

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

{{ session('success') }}

<button type="button"
        class="btn-close"
        data-bs-dismiss="alert">

</button>

</div>

@endif

<!-- Responsive Table -->

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark text-center">

<tr>

<th>ID</th>

<th>Customer Info</th>

<th>Location</th>

<th>Contact</th>

<th>GSTIN</th>

<th>Contact Persons</th>

<th>Created</th>

<th>Modified</th>

<th width="150">Action</th>

</tr>

</thead>

<tbody>

@forelse($customers as $customer)

<tr>

<!-- ID -->

<td class="text-center">

{{ $customer->id }}

</td>

<!-- Customer Info -->

<td>

<strong class="text-primary">

{{ $customer->customer }}

</strong>

<br>

<small class="text-muted">

Code :

{{ $customer->customer_code }}

</small>

</td>

<!-- Location -->

<td>

<span class="badge bg-primary">

{{ $customer->country->country ?? '' }}

</span>

<br><br>

<span class="badge bg-success">

{{ $customer->state->state ?? '' }}

</span>

<br><br>

<span class="badge bg-warning text-dark">

{{ $customer->city->city ?? '' }}

</span>

</td>

<!-- Contact -->

<td>

<strong>

📞 {{ $customer->phone_no }}

</strong>

<br>

📧 {{ $customer->email }}

</td>

<!-- GSTIN -->

<td>

<span class="badge bg-info text-dark">

{{ $customer->gstin }}

</span>

</td>

<!-- Contact Persons -->

<td>

@foreach($customer->contacts as $contact)

<div class="border rounded p-2 mb-2 bg-light">

<strong class="text-dark">

{{ $contact->contact_person }}

</strong>

<br>

<small>

📱 {{ $contact->mobile_no }}

</small>

<br>

<small>

📧 {{ $contact->email_id }}

</small>

</div>

@endforeach

</td>

<!-- Created -->

<td>

<strong>

{{ $customer->created_by }}

</strong>

<br>

<small class="text-muted">

{{ $customer->created_at->format('d-m-Y') }}

</small>

</td>

<!-- Modified -->

<td>

<strong>

{{ $customer->modified_by }}

</strong>

<br>

<small class="text-muted">

{{ $customer->updated_at->format('d-m-Y') }}

</small>

</td>

<!-- Action -->

<td class="text-center">

<a href="{{ route('customer.edit', $customer->id) }}"
   class="btn btn-warning btn-sm mb-1">

<i class="fa fa-edit"></i>

Edit

</a>

<form action="{{ route('customer.destroy', $customer->id) }}"
      method="POST">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
        onclick="return confirm('Are you sure?')">

<i class="fa fa-trash"></i>

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="9"
    class="text-center text-danger">

No Customers Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</div>

@endsection
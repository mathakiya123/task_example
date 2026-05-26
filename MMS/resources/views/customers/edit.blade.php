@extends('layout.app')

@section('content')

<div class="container">

<div class="card mt-4">

<div class="card-header">

    <h3>Edit Customer</h3>

</div>

<div class="card-body">

<form action="{{ route('customer.update', $customer->id) }}"
      method="POST">

@csrf
@method('PUT')

<!-- Customer Code -->

<div class="mb-3">

    <label>Customer Code</label>

    <input type="text"
           name="customer_code"
           value="{{ $customer->customer_code }}"
           class="form-control">

</div>

<!-- Customer Name -->

<div class="mb-3">

    <label>Customer Name</label>

    <input type="text"
           name="customer"
           value="{{ $customer->customer }}"
           class="form-control">

</div>

<!-- Address -->

<div class="mb-3">

    <label>Address</label>

    <textarea name="address"
              class="form-control">{{ $customer->address }}</textarea>

</div>

<!-- Country -->

<div class="mb-3">

    <label>Country</label>

    <select name="country_id"
            id="country"
            class="form-control">

        <option value="">
            Select Country
        </option>

        @foreach($countries as $country)

        <option value="{{ $country->id }}"
            {{ $customer->country_id == $country->id ? 'selected' : '' }}>

            {{ $country->country }}

        </option>

        @endforeach

    </select>

</div>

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
            {{ $customer->state_id == $state->id ? 'selected' : '' }}>

            {{ $state->state }}

        </option>

        @endforeach

    </select>

</div>

<!-- City -->

<div class="mb-3">

    <label>City</label>

    <select name="city_id"
            id="city"
            class="form-control">

        <option value="">
            Select City
        </option>

        @foreach($cities as $city)

        <option value="{{ $city->id }}"
            {{ $customer->city_id == $city->id ? 'selected' : '' }}>

            {{ $city->city }}

        </option>

        @endforeach

    </select>

</div>

<!-- Pincode -->

<div class="mb-3">

    <label>Pincode</label>

    <input type="text"
           name="pincode"
           value="{{ $customer->pincode }}"
           class="form-control">

</div>

<!-- Phone -->

<div class="mb-3">

    <label>Phone</label>

    <input type="text"
           name="phone_no"
           value="{{ $customer->phone_no }}"
           class="form-control">

</div>

<!-- Email -->

<div class="mb-3">

    <label>Email</label>

    <input type="email"
           name="email"
           value="{{ $customer->email }}"
           class="form-control">

</div>

<!-- Website -->

<div class="mb-3">

    <label>Website</label>

    <input type="text"
           name="web_address"
           value="{{ $customer->web_address }}"
           class="form-control">

</div>

<!-- GSTIN -->

<div class="mb-3">

    <label>GSTIN</label>

    <input type="text"
           name="gstin"
           value="{{ $customer->gstin }}"
           class="form-control">

</div>

<!-- PAN -->

<div class="mb-3">

    <label>PAN</label>

    <input type="text"
           name="pan"
           value="{{ $customer->pan }}"
           class="form-control">

</div>

<!-- Payment Terms -->

<div class="mb-3">

    <label>Payment Terms</label>

    <input type="text"
           name="payment_terms"
           value="{{ $customer->payment_terms }}"
           class="form-control">

</div>

<hr>

<h4>Contact Persons</h4>

<div id="contact_area">

@foreach($customer->contacts as $key => $contact)

<div class="row mt-3 contact_row">

<!-- Contact Person -->

<div class="col-md-2">

<input type="text"
       name="contact_person[]"
       value="{{ $contact->contact_person }}"
       class="form-control">

</div>

<!-- Designation -->

<div class="col-md-2">

<input type="text"
       name="designation[]"
       value="{{ $contact->designation }}"
       class="form-control">

</div>

<!-- Phone -->

<div class="col-md-2">

<input type="text"
       name="phone_no_contact[]"
       value="{{ $contact->phone_no }}"
       class="form-control">

</div>

<!-- Mobile -->

<div class="col-md-2">

<input type="text"
       name="mobile_no[]"
       value="{{ $contact->mobile_no }}"
       class="form-control">

</div>

<!-- Email -->

<div class="col-md-2">

<input type="email"
       name="email_id[]"
       value="{{ $contact->email_id }}"
       class="form-control">

</div>

<!-- Remove -->

<div class="col-md-2">

<button type="button"
        class="btn btn-danger remove_row">

    Remove

</button>

</div>

<!-- Checkboxes -->

<div class="col-md-12 mt-2">

<label>

<input type="checkbox"
       name="send_sms_report[{{ $key }}]"
       value="1"
       {{ $contact->send_sms_report ? 'checked' : '' }}>

SMS Report

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_sms_invoice[{{ $key }}]"
       value="1"
       {{ $contact->send_sms_invoice ? 'checked' : '' }}>

SMS Invoice

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_email_report[{{ $key }}]"
       value="1"
       {{ $contact->send_email_report ? 'checked' : '' }}>

Email Report

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_email_invoice[{{ $key }}]"
       value="1"
       {{ $contact->send_email_invoice ? 'checked' : '' }}>

Email Invoice

</label>

</div>

</div>

@endforeach

</div>

<br>

<button type="button"
        id="add_more"
        class="btn btn-success w-25">

    Add More Contact

</button>

<button class="btn btn-primary w-50 ">

    Update Customer

</button>

</form>

</div>

</div>

</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

let rowCount = "{{ $customer->contacts->count() }}";

/**
 * Country → State
 */

$('#country').change(function(){

    var country_id = $(this).val();

    $.ajax({

        url:'/get-states/'+country_id,

        type:'GET',

        success:function(response)
        {
            var data = '';

            data += '<option value="">Select State</option>';

            response.forEach(function(state){

                data += `<option value="${state.id}">
                            ${state.state}
                         </option>`;
            });

            $('#state').html(data);
        }

    });

});

/**
 * State → City
 */

$('#state').change(function(){

    var state_id = $(this).val();

    $.ajax({

        url:'/get-cities/'+state_id,

        type:'GET',

        success:function(response)
        {
            var data = '';

            data += '<option value="">Select City</option>';

            response.forEach(function(city){

                data += `<option value="${city.id}">
                            ${city.city}
                         </option>`;
            });

            $('#city').html(data);
        }

    });

});

/**
 * Add More Contact
 */

$('#add_more').click(function(){

$('#contact_area').append(`

<div class="row mt-3 contact_row">

<div class="col-md-2">

<input type="text"
       name="contact_person[]"
       placeholder="Contact Person"
       class="form-control">

</div>

<div class="col-md-2">

<input type="text"
       name="designation[]"
       placeholder="Designation"
       class="form-control">

</div>

<div class="col-md-2">

<input type="text"
       name="phone_no_contact[]"
       placeholder="Phone"
       class="form-control">

</div>

<div class="col-md-2">

<input type="text"
       name="mobile_no[]"
       placeholder="Mobile"
       class="form-control">

</div>

<div class="col-md-2">

<input type="email"
       name="email_id[]"
       placeholder="Email"
       class="form-control">

</div>

<div class="col-md-2">

<button type="button"
        class="btn btn-danger remove_row">

    Remove

</button>

</div>

<div class="col-md-12 mt-2">

<label>

<input type="checkbox"
       name="send_sms_report[${rowCount}]"
       value="1">

SMS Report

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_sms_invoice[${rowCount}]"
       value="1">

SMS Invoice

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_email_report[${rowCount}]"
       value="1">

Email Report

</label>

<label class="ms-2">

<input type="checkbox"
       name="send_email_invoice[${rowCount}]"
       value="1">

Email Invoice

</label>

</div>

</div>

`);

rowCount++;

});

/**
 * Remove Row
 */

$(document).on('click', '.remove_row', function(){

    $(this).closest('.contact_row').remove();

});

</script>

@endsection
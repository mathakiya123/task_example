@extends('layout.app')

@section('content')

<div class="container">

    <div class="card mt-4">

        <div class="card-header bg-primary text-white">

            <h3>Add Customer</h3>

        </div>

        <div class="card-body">

            <!-- Validation Errors -->

            @if ($errors->any())

            <div class="alert alert-danger">

                <ul>

                    @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            <form action="{{ route('customer.store') }}"
                  method="POST">

                @csrf

                <!-- Customer Code -->

                <div class="mb-3">

                    <label>Customer Code</label>

                    <input type="text"
                           name="customer_code"
                           class="form-control">

                </div>

                <!-- Customer Name -->

                <div class="mb-3">

                    <label>Customer Name</label>

                    <input type="text"
                           name="customer"
                           class="form-control">

                </div>

                <!-- Address -->

                <div class="mb-3">

                    <label>Address</label>

                    <textarea name="address"
                              class="form-control"></textarea>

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

                        <option value="{{ $country->id }}">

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

                    </select>

                </div>

                <!-- Pincode -->

                <div class="mb-3">

                    <label>Pincode</label>

                    <input type="text"
                           name="pincode"
                           class="form-control">

                </div>

                <!-- Phone -->

                <div class="mb-3">

                    <label>Phone</label>

                    <input type="text"
                           name="phone_no"
                           class="form-control">

                </div>

                <!-- Email -->

                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control">

                </div>

                <!-- Website -->

                <div class="mb-3">

                    <label>Website</label>

                    <input type="text"
                           name="web_address"
                           class="form-control">

                </div>

                <!-- GSTIN -->

                <div class="mb-3">

                    <label>GSTIN</label>

                    <input type="text"
                           name="gstin"
                           class="form-control">

                </div>

                <!-- PAN -->

                <div class="mb-3">

                    <label>PAN</label>

                    <input type="text"
                           name="pan"
                           class="form-control">

                </div>

                <!-- Payment Terms -->

                <div class="mb-3">

                    <label>Payment Terms</label>

                    <input type="text"
                           name="payment_terms"
                           class="form-control">

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                    <h4>Contact Persons</h4>

                    <button type="button"
                            id="add_more"
                            class="btn btn-success">

                        Add More

                    </button>

                </div>

                <div id="contact_area">

                    <div class="row contact_row border p-3 mt-3 rounded">

                        <!-- Contact Person -->

                        <div class="col-md-3 mb-2">

                            <label>Contact Person</label>

                            <input type="text"
                                   name="contact_person[]"
                                   class="form-control">

                        </div>

                        <!-- Designation -->

                        <div class="col-md-3 mb-2">

                            <label>Designation</label>

                            <input type="text"
                                   name="designation[]"
                                   class="form-control">

                        </div>

                        <!-- Phone -->

                        <div class="col-md-3 mb-2">

                            <label>Phone</label>

                            <input type="text"
                                   name="phone_no_contact[]"
                                   class="form-control">

                        </div>

                        <!-- Mobile -->

                        <div class="col-md-3 mb-2">

                            <label>Mobile</label>

                            <input type="text"
                                   name="mobile_no[]"
                                   class="form-control">

                        </div>

                        <!-- Email -->

                        <div class="col-md-4 mb-2">

                            <label>Email</label>

                            <input type="email"
                                   name="email_id[]"
                                   class="form-control">

                        </div>

                        <!-- Checkboxes -->

                        <div class="col-md-8 mt-4">

                            <label class="me-3"> 

                                <input type="checkbox"
                                       name="send_sms_report[0]"
                                       value="1">

                                SMS Report

                            </label>

                            <label class="me-3">

                                <input type="checkbox"
                                       name="send_sms_invoice[0]"
                                       value="1">

                                SMS Invoice

                            </label>

                            <label class="me-3">

                                <input type="checkbox"
                                       name="send_email_report[0]"
                                       value="1">

                                Email Report

                            </label>

                            <label class="me-3">

                                <input type="checkbox"
                                       name="send_email_invoice[0]"
                                       value="1">

                                Email Invoice

                            </label>

                        </div>

                    </div>

                </div>

                <br>

                <button type="submit"
                        class="btn btn-primary w-100">

                    Save Customer

                </button>

            </form>

        </div>

    </div>

</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

let rowCount = 1;

/*
|--------------------------------------------------------------------------
| Country → State
|--------------------------------------------------------------------------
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

                data += `
                    <option value="${state.id}">
                        ${state.state}
                    </option>
                `;
            });

            $('#state').html(data);

            $('#city').html(
                '<option value="">Select City</option>'
            );
        }

    });

});

/*
|--------------------------------------------------------------------------
| State → City
|--------------------------------------------------------------------------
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

                data += `
                    <option value="${city.id}">
                        ${city.city}
                    </option>
                `;
            });

            $('#city').html(data);
        }

    });

});

/*
|--------------------------------------------------------------------------
| Add More Contact
|--------------------------------------------------------------------------
*/

$('#add_more').click(function(){

$('#contact_area').append(`

<div class="row contact_row border p-3 mt-3 rounded">

<div class="col-md-3 mb-2">

<label>Contact Person</label>

<input type="text"
       name="contact_person[]"
       class="form-control">

</div>

<div class="col-md-3 mb-2">

<label>Designation</label>

<input type="text"
       name="designation[]"
       class="form-control">

</div>

<div class="col-md-3 mb-2">

<label>Phone</label>

<input type="text"
       name="phone_no_contact[]"
       class="form-control">

</div>

<div class="col-md-3 mb-2">

<label>Mobile</label>

<input type="text"
       name="mobile_no[]"
       class="form-control">

</div>

<div class="col-md-4 mb-2">

<label>Email</label>

<input type="email"
       name="email_id[]"
       class="form-control">

</div>

<div class="col-md-6 mt-4">

<label class="me-3">

<input type="checkbox"
       name="send_sms_report[${rowCount}]"
       value="1">

SMS Report

</label>

<label class="me-3">

<input type="checkbox"
       name="send_sms_invoice[${rowCount}]"
       value="1">

SMS Invoice

</label>

<label class="me-3">

<input type="checkbox"
       name="send_email_report[${rowCount}]"
       value="1">

Email Report

</label>

<label class="me-3">

<input type="checkbox"
       name="send_email_invoice[${rowCount}]"
       value="1">

Email Invoice

</label>

</div>

<div class="col-md-2 mt-4">

<button type="button"
        class="btn btn-danger remove_row">

Remove

</button>

</div>

</div>

`);

rowCount++;

});

/*
|--------------------------------------------------------------------------
| Remove Row
|--------------------------------------------------------------------------
*/

$(document).on('click', '.remove_row', function(){

    $(this).closest('.contact_row').remove();

});

</script>

@endsection
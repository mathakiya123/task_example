<?php

namespace App\Http\Controllers;
use App\Models\customer;
use App\Models\city;
use App\Models\country;
use App\Models\customerContact;
use App\Models\state;


use Illuminate\Http\Request;

class CustomerController extends Controller
{
  
   public function index()
    {
        $customers=customer::with([
            'country',
            'state',
            'city',
            'contacts'
        ])->latest()->get();

        return view('customers.index',compact('customers'));
    }

    
     
    public function create()
    {
         $countries = Country::all();
        return view('customers.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([

            // Customer

            'customer_code' => 'required|unique:customers,customer_code',

            'customer' => 'required',

            'country_id' => 'required',

            'state_id' => 'required',

            'city_id' => 'required',

            'email' => 'nullable|email',

            'gstin' => 'nullable|size:15',

            'pan' => 'nullable|size:10',

            // Contact Person

            'contact_person.*' => 'required',

            'mobile_no.*' => 'nullable|digits:10',

            'email_id.*' => 'nullable|email',

        ]);

        /**
         * Customer Save
         */

        $customer = Customer::create([

            'customer_code' => $request->customer_code,

            'customer' => $request->customer,

            'address' => $request->address,

            'country_id' => $request->country_id,

            'state_id' => $request->state_id,

            'city_id' => $request->city_id,

            'pincode' => $request->pincode,

            'phone_no' => $request->phone_no,

            'email' => $request->email,

            'web_address' => $request->web_address,

            'gstin' => $request->gstin,

            'pan' => $request->pan,

            'payment_terms' => $request->payment_terms,

            'created_by' => 1

        ]);

        /**
         * Multiple Contact Save
         */

        if($request->contact_person)
        {
            foreach($request->contact_person as $key => $person)
            {
                CustomerContact::create([

                    'customer_id' => $customer->id,

                    'contact_person' => $request->contact_person[$key],

                    'designation' => $request->designation[$key],

                    'phone_no' => $request->phone_no_contact[$key],

                    'mobile_no' => $request->mobile_no[$key],

                    'email_id' => $request->email_id[$key],

                    'send_sms_report' =>
                        isset($request->send_sms_report[$key]) ? 1 : 0,

                    'send_sms_invoice' =>
                        isset($request->send_sms_invoice[$key]) ? 1 : 0,

                    'send_email_report' =>
                        isset($request->send_email_report[$key]) ? 1 : 0,

                    'send_email_invoice' =>
                        isset($request->send_email_invoice[$key]) ? 1 : 0,

                    'created_by' => 1

                ]);
            }
        }

        return redirect()
                ->route('customers.index')
                ->with('success', 'Customer Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $customer = Customer::with('contacts')
                    ->findOrFail($id);

        $countries = Country::all();

        $states = state::where(
                        'country_id',
                        $customer->country_id
                    )->get();

        $cities = City::where(
                        'state_id',
                        $customer->state_id
                    )->get();

        return view('customers.edit', compact(

            'customer',
            'countries',
            'states',
            'cities'

        ));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([

            'customer_code' =>
                'required|unique:customers,customer_code,'.$id,

            'customer' => 'required',

            'country_id' => 'required',

            'state_id' => 'required',

            'city_id' => 'required',

        ]);

        $customer = Customer::findOrFail($id);

        /**
         * Update Customer
         */

        $customer->update([

            'customer_code' => $request->customer_code,

            'customer' => $request->customer,

            'address' => $request->address,

            'country_id' => $request->country_id,

            'state_id' => $request->state_id,

            'city_id' => $request->city_id,

            'pincode' => $request->pincode,

            'phone_no' => $request->phone_no,

            'email' => $request->email,

            'web_address' => $request->web_address,

            'gstin' => $request->gstin,

            'pan' => $request->pan,

            'payment_terms' => $request->payment_terms,

            'modified_by' => 1

        ]);

        /**
         * Old Contacts Delete
         */

        CustomerContact::where(
            'customer_id',
            $customer->id
        )->delete();

        /**
         * Reinsert Contacts
         */

        if($request->contact_person)
        {
            foreach($request->contact_person as $key => $person)
            {
                CustomerContact::create([

                    'customer_id' => $customer->id,

                    'contact_person' =>
                        $request->contact_person[$key],

                    'designation' =>
                        $request->designation[$key],

                    'phone_no' =>
                        $request->phone_no_contact[$key],

                    'mobile_no' =>
                        $request->mobile_no[$key],

                    'email_id' =>
                        $request->email_id[$key],

                    'send_sms_report' =>
                        isset($request->send_sms_report[$key]) ? 1 : 0,

                    'send_sms_invoice' =>
                        isset($request->send_sms_invoice[$key]) ? 1 : 0,

                    'send_email_report' =>
                        isset($request->send_email_report[$key]) ? 1 : 0,

                    'send_email_invoice' =>
                        isset($request->send_email_invoice[$key]) ? 1 : 0,

                    'modified_by' => 1

                ]);
            }
        }

         return redirect()
                ->route('customers.index')
                ->with('success', 'Customer Updated Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
 public function destroy($id)
    {
        Customer::findOrFail($id)->delete();

        return redirect()
                ->route('customers.index')
                ->with('success', 'Customer Deleted Successfully');
    }




       public function getStates($country_id)
    {
        return state::where(
                    'country_id',
                    $country_id
                )->get();
    }



     public function getCities($state_id)
    {
        return city::where(
                    'state_id',
                    $state_id
                )->get();
    }

}

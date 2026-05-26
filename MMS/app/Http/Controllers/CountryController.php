<?php

namespace App\Http\Controllers;
use App\Models\country;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $countries = country::latest()->get();
        return view('country.index', compact('countries'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'country' => 'required|unique:countries,country'
    ]);

    country::create([
        'country' => $request->country,
        'created_by' => 1
    ]);

   return redirect()
                ->route('country.index')
                ->with('success', 'Country Added Successfully');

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
        $country=country::where('id',$id)->first();
        return view('country.edit',compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'country' => 'required|unique:countries,country,'.$id
    ]); 

    country::where('id',$id)->update([
        'country' => $request->country,
        'modified_by' => 1
    ]);


    return redirect()
                 ->route('country.index')
                 ->with('success', 'Country Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        country::where('id',$id)->delete();
        return redirect()
                 ->route('country.index')
                 ->with('success', 'Country Deleted Successfully');
    }
}

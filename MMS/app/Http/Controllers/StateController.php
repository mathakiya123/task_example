<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\state;
use App\Models\country;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $states = state::with('country')->latest()->get();
        return view('states.index', compact('states'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function getStates($country_id)
{
    $states = State::where('country_id', $country_id)->get();

    return response()->json($states);
}


    public function create()
    {
        $countries = country::all();
        return view('states.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
             'country_id' => 'required',   
            'state' => 'required',
            'state_code' => 'unique:states,state_code'
        ]);

        state::create([
            'country_id' => $request->country_id,
            'state' => $request->state,
            'state_code' => $request->state_code,
            'created_by' => 1
        ]);

        return redirect()
                ->route('states.index')
                ->with('success', 'State Added Successfully');  
        
        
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
        $state=state::where('id',$id)->first();
        $countries = country::all();
        return view('states.edit',compact('state','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
             'country_id' => 'required',   
            'state' => 'required',
            'state_code' => 'unique:states,state_code,'.$id
        ]);

        state::where('id',$id)->update([
            'country_id' => $request->country_id,
            'state' => $request->state,
            'state_code' => $request->state_code,
            'modified_by' => 1
        ]);

        return redirect()
                ->route('states.index')
                ->with('success', 'State Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        state::where('id',$id)->delete();

        return redirect()
                ->route('states.index')
                ->with('success', 'State Deleted Successfully');
    }
}

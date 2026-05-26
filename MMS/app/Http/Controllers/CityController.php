<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\city;
use App\Models\state;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $cities = city::with('state.country')
                    ->latest()
                    ->get();

        return view('citys.index', compact('cities'));
    }


    /**
     * Show the form for creating a new resource.
     */
   public function create()
    {
        $states = State::with('country')->get();

        return view('citys.create', compact('states'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'state_id' => 'required',

            'city' => 'required'

        ]);

        city::create([

            'state_id' => $request->state_id,

            'city' => $request->city,

            'created_by' => 1

        ]);

        return redirect()
                ->route('city.index')
                ->with('success', 'City Added Successfully');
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
          $states = State::with('country')->get();
          $city=city::where('id',$id)->first();
          return view('citys.edit',compact('states','city'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $request->validate([

        'state_id' => 'required',

        'city' => 'required'

    ]);

    $city = City::findOrFail($id);

    $city->update([

        'state_id' => $request->state_id,

        'city' => $request->city,

        'modified_by' => 1

    ]);

    return redirect()
            ->route('city.index')
            ->with('success', 'City Updated Successfully');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        city::where('id',$id)->delete();
        return redirect()->route('city.index')->with('success','City Updated Successfully');
    }
}

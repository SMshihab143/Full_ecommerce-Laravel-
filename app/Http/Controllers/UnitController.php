<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $units = Unit::all();
        return view('admins.unit.index',compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admins.unit.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $units = new Unit;
      $units->id = $request->category;
      $units->name = $request->name;
      $units->description = $request->description;

      $units->save();
       return redirect()->route('units.index')->with('success', 'Unit successfully created.');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $units = Unit::findOrFail($id);
        return view('admins.unit.view', compact('units'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $units = Unit::findOrFail($id);
        return view('admins.unit.form', compact('units'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         $units = Unit::findOrFail($id);

    
    $units->name = $request->input('name');
    $units->description = $request->input('description');
     $units->save();

    return redirect()->route('units.index')->with('success', 'unit successfully updated.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $units = Unit::findOrFail($id);

        $units->delete();

        return redirect()->route('units.index')  ->with('success', 'Unit successfully deleted.');
    }
     public function change_status(Unit $unit)
    {
        if($unit->status==1)
        {
            $unit->update(['status'=>0]);
        }
        else{
            $unit->update(['status'=>1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    
    }
}

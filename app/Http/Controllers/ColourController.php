<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colour;

class ColourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $colours = Colour::all();
        return view('admins.colour.index',compact('colours'));
    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admins.colour.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $colours = explode(',',$request->colour);
         $coloursArray = new Colour;
      $coloursArray->size = json_encode($colours);
      $coloursArray->save();
       return redirect()->route('colours.index')->with('success', 'colours successfully created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $colours = Colour::findOrFail($id);
        return view('admins.colour.form', compact('colours'));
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
       $colours = Colour::findOrFail($id);
    $colours->size = $request->input('colour');
     $colours->save();

    return redirect()->route('colours.index')->with('success', 'colours successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $colours = Colour::findOrFail($id);

        $colours->delete();

        return redirect()->route('colours.index')  ->with('success', 'colours successfully deleted.');
    }
     public function change_status(Colour $colour)
    {
        if($colour->status==1)
        {
            $colour->update(['status'=>0]);
        }
        else{
            $colour->update(['status'=>1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    
    }
}

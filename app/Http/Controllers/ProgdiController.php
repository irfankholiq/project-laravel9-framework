<?php

namespace App\Http\Controllers;
use App\Models\progdi;
use Illuminate\Http\Request;

class ProgdiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $progdi = progdi::orderBy('id','desc')->paginate(5);
        return view('progdi.index',compact('progdi'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('progdi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nm_fakultas' => 'required',
            'nm_progdi' => 'required',
        ]);

        progdi::create($request->post());


        return redirect()->route('progdi.index')->with('success','Data Program Studi Berhasil disimpan.');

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
    public function edit(progdi $progdi)
    {
        return view('progdi.edit',compact('progdi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, progdi $progdi)
    {
        $request->validate([
        'nm_fakultas' => 'required',
        'nm_progdi' => 'required',
        ]);

        $progdi->fill($request->post())->save();
        return redirect()->route('progdi.index')->with('success','Data Program Studi berhasil diupdated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Progdi $progdi)
    {
        $progdi->delete();
        return redirect()->route('progdi.index')->with('success','Data Program Studi berhasil dideleted');
    }
}

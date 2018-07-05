<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Attribute;
use App\AttributeValue;
use App\Http\Traits\AppUtil;

class AttributesController extends Controller
{
    use AppUtil;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkIfAdmin();
        $attributes = Attribute::paginate(10);
        return view('app.attribute.index')->with('attributes', $attributes);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->checkIfAdmin();
        $this->validate($request, [
            'name' => 'required',
            'type' => 'required'
        ]);

        //Create new Attribute
        $attribute = new Attribute;
        $attribute->name = $request->input('name');
        $attribute->type = $request->input('type');
        $attribute->save();

        return redirect('/attribute')->with('success','Attribute Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $this->checkIfAdmin();
        $attribute = Attribute::find($id);
        return view('app.attribute.show')->with('attribute', $attribute);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        $this->checkIfAdmin();
        $this->validate($request, [
            'name' => 'required',
            'type' => 'required'
        ]);

        //Update new Attribute
        $attribute = Attribute::find($id);
        $attribute->name = $request->input('name');
        $attribute->type = $request->input('type');
        $attribute->save();

        return redirect('/attribute/'.$id)->with('success','Attribute Created');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->checkIfAdmin();
        $attribute = Attribute::find($id);
        $attribute->delete();

        return redirect('/attribute')->with('success','Attribute Deleted');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Attribute;
use App\AttributeValue;
use App\Log;
use App\Http\Traits\AppUtil;
use Auth;
use Config;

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
        $this->middleware('testauth');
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
        return view('app.attribute.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('attributes', $attributes);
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
            'type' => 'required',
            'order' => 'required|integer'
        ]);

        //Create new Attribute
        $attribute = new Attribute;
        $attribute->name = $request->input('name');
        $attribute->description = $request->input('description');
        $attribute->type = $request->input('type');
        $attribute->order = $request->input('order');
        $attribute->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.ATTRIBUTE');
        $log->action = Config::get('constants.action.CREATE');
        $log->description = 'Create Attribute - '.$attribute;
        $log->save();

        return redirect('/attribute')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Attribute Created');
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
        return view('app.attribute.show')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('attribute', $attribute);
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
            'type' => 'required',
            'order' => 'required|integer'
        ]);

        //Update new Attribute
        $attribute = Attribute::find($id);
        $attribute_old = clone $attribute;
        $attribute->name = $request->input('name');
        $attribute->description = $request->input('description');
        $attribute->type = $request->input('type');
        $attribute->order = $request->input('order');
        $attribute->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.ATTRIBUTE');
        $log->action = Config::get('constants.action.UPDATE');
        $log->description = 'Update Attribute - FROM: '.$attribute_old.' TO: '.$attribute;
        $log->save();

        return redirect('/attribute/'.$id)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Attribute Updated');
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

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.ATTRIBUTE');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Attribute - '.$attribute;
        $log->save();

        $attribute->delete();

        return redirect('/attribute')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Attribute Deleted');
    }
}

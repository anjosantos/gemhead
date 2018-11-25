<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AttributeValue;
use App\Log;
use App\Http\Traits\AppUtil;
use Auth;
use Config;

class AttributeValuesController extends Controller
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
        //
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
        $av = new AttributeValue;
        $av->attribute_id = $request->input('id');
        $av->value = $request->input('value');
        $av->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.ATTRIBUTE_VALUES');
        $log->action = Config::get('constants.action.CREATE');
        $log->description = 'Create Attribute Values - '.$av;
        $log->save();

        return redirect('/attribute/'.$request->input('id'))
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Value Added');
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
        //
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
        $attributevalue = AttributeValue::find($id);
        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.ATTRIBUTE_VALUES');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Attribute Values - '.$attributevalue;
        $log->save();
        $attributevalue->delete();


        return redirect(url()->previous())
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Value Deleted');
    }
}

<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Category;
use App\Attribute;
use App\Log;
use App\Http\Traits\AppUtil;
use Auth;
use Config;

class CategoriesController extends Controller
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
        $categories = Category::orderBy('name','asc')->orderBy('subname','asc')->get();
        return view('app.category.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('categories', $categories);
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
            'subname' => 'required'
        ]);

        //Create new Category
        $category = new Category;
        $category->name = $request->input('name');
        $category->subname = $request->input('subname');
        $category->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.CATEGORY');
        $log->action = Config::get('constants.action.CREATE');
        $log->description = 'Create Category - '.$category;
        $log->save();

        return redirect('/category')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Category Created');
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
        $category = Category::find($id);
        $notattributesids = DB::table('attributes')->join('attribute_category','attributes.id', '=', 'attribute_category.attribute_id')->select('attributes.id')->where('attribute_category.category_id',$id)->pluck('id');
        $notattributes = DB::table('attributes')->whereNotIn('attributes.id', $notattributesids)->get();


        return view('app.category.show')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('category', $category)
            ->with('notattributes', $notattributes);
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
            'subname' => 'required'
        ]);

        //Update new Category
        $category = Category::find($id);
        $old_category = clone $category;
        $category->name = $request->input('name');
        $category->subname = $request->input('subname');
        $category->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.CATEGORY');
        $log->action = Config::get('constants.action.UPDATE');
        $log->description = 'Update Category - FROM: '.$old_category.' TO: '.$category;
        $log->save();

        return redirect('/category')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Category Updated');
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
        $category = Category::find($id);

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.CATEGORY');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Category - '.$category;
        $log->save();

        $category->delete();

        return redirect('/category')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Category Deleted');
    }
    public function addAttribute(){
        $this->checkIfAdmin();
        $cid = Route::input('cid');
        $aid = Route::input('aid');
        $category = Category::find($cid);
        $category->attributes()->attach($aid);

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.CATEGORY');
        $log->action = Config::get('constants.action.ADD_ATTRIBUTE');
        $log->description = 'Add Attribute('.$aid.') to Category - '.$category;
        $log->save();

        return redirect('/category/'.$cid)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Attribute added from Category');
    }
    public function removeAttribute(){
        $this->checkIfAdmin();
        $cid = Route::input('cid');
        $aid = Route::input('aid');
        $category = Category::find($cid);
        $category->attributes()->detach($aid);

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.CATEGORY');
        $log->action = Config::get('constants.action.REMOVE_ATTRIBUTE');
        $log->description = 'Remove Attribute('.$aid.') from Category - '.$category;
        $log->save();

        return redirect('/category/'.$cid)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Attribute removed from Category');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Category;

class CategoriesController extends Controller
{
    function submit(Request $request){
        $this->validate($request, [
            'name' => 'required'
        ]);

        //Create new Location
        $category = new Category;
        $category->name = $request->input('name');
        $category->save();

        return redirect('/category')->with('success','Category Created');
    }

    function getCategories(){
        $categories = Category::all();

        return view('app.category')->with('categories', $categories);
    }
}

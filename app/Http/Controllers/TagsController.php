<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TagsController extends Controller
{
    // public function __construct(){
    //     Gate::authorize('admin-control');
    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::paginate();
        return view('tags.index',compact('tags'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $tag = $request->validate([
            'name'=>['required','string','min:3']
        ]);
        Tag::create($tag);
        return to_route('tags.index')->with('success' , 'tag added successfuly');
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
        $tag = Tag::findOrFail($id);
        Gate::authorize('view',$tag);
        return view('tags.edit',compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Tag $tag)
    {
        Gate::authorize('view',$tag);
        $data = $request->validate([
            'name'=>'required|string|min:3'
        ]);
        Tag::where('id',$tag->id)->update($data);
        return to_route('tags.index')->with('success','data updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Tag::where('id' , $id)->delete();
        // i could use model binding instead of where bacause the variable parameter in route its name is tag so taht 
        // i can replace $id with Tag $tag -----> this is model binding
        return back()->with('delete' , 'data dleted successfuly');
    }
}

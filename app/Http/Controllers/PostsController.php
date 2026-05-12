<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class PostsController extends Controller
{
    public function home(){
       //1) get posts from db
       $posts = Post::orderBy('id','DESC')->get();
       //2) show home view
       return view('home',compact('posts'));
    }
    //
    public function index(){
       // $postsFromDB = Post::all(); //collection object
        $postsFromDB = Post::orderBy('id','DESC')->paginate(); //collection object
        //dd($postsFromDB);
       // $localPosts=[
       //     ['id'=>'1' , 'title'=>'php' , 'PostedBy'=>'youssef' , 'CreatedAt'=>'2025:7:13'],
       //     ['id'=>'2' , 'title'=>'html' , 'PostedBy'=>'ahmed' , 'CreatedAt'=>'2025:6:1'],
       //     ['id'=>'3' , 'title'=>'css' , 'PostedBy'=>'mohamed' , 'CreatedAt'=>'2025:9:5'],
       // ];
        return view("posts.index" , ['posts'=>$postsFromDB]);
    }

    public function show($postId){
        $singlePostFromDB = Post::findOrFail($postId); // model object
        //dd($singlePostFromDB);
        //$singlePostFromDB = Post::where('id',$postId)->first(); // model object
       // $singlePostFromDB = Post::where('id',$postId)->get(); // collection object
       // $localpost =  ['id'=>'1' , 'details'=>'php is a programming language' , 'title'=>'php' , 'PostedBy'=>'youssef' , 'CreatedAt'=>'2025:7:13'];
       if(is_null($singlePostFromDB)) {
        return to_route('posts.index');
       }
       return view('posts.show',['post'=>$singlePostFromDB]);
    }


    public function create(){
        Gate::authorize('create-post');
        $users = User::all('name','id');
        $tags = Tag::select('id','name')->get();
        //$users =  User::select('id','name')->get();
        //dd($Posts_creators);
        return view('posts.create',compact('users','tags'));
    }

    public function store(Request $request){
        // code to validate the data
        request()->validate([
            'title' => ['required','string','min:3'],
            'description' => ['required','string','min:5','max:1500'],
            'id'  => ['required','exists:users,id'],
            'image' =>['required','image','mimes:jpg,jpeg,png,gif'],
        ]);
        $image = $request->file('image')->store('public');
        //1) get the user data
        $data = request()->all();
        //2) store the submitted data in database
        $post = new Post();
        $post->title = $data['title'];
        $post->description = $data['description'];
        $post->user_id = $data['id'];
        $post->image = $image;
        $post->save();
//         Post::create([
//     'title' => $data['title'],
//     'description' => $data['description'],
//     'user_id' => $data['id'],
//     'image' => $image
// ]);
        $post->tags()->sync($request->tags);
        //3) redirect to index.blade.php
        return to_route('posts.index');
    }


    public function edit($id){
        $local_id = $id;
        $singlePostFromDB = Post::findOrFail($local_id);
        $users = User::all('name','id');
        $tags = Tag::select('id','name')->get();
        return view('posts.edit',['id'=>$local_id,'users'=>$users ,'post'=>$singlePostFromDB,'tags'=>$tags]);
    }

    public function update($id){
        // code to validate date
        request()->validate([
            'title' =>['required','min:3'],
            'description' =>['required','min:5'],
            'id' =>['required','exists:users,id'],
            'image'=>['required','image','mimes:jpg,jpeg,png,gif']
        ]);
        //1)get data
        $data = request()->all();
        $local_id = $id;
        //dd($data);
        //2) update data in data base
        $post = Post::findOrFail($local_id);
        $old_image = $post->image ;
        $post->title = $data['title'] ;
        $post->description = $data['description'] ;
        $post->user_id = $data['id'] ;
        if(request()->hasFile('image')){
            $new_image = request()->file('image')->store('public');
            File::delete($old_image);
            $post->image = $new_image;
            }

        $post->save();
          // delete last tags before update
        $post->tags()->detach();
          // async new tags
        $post->tags()->sync(request()->tags);
        //3) redirect to index.blade.php
        return to_route('posts.index',$local_id)->with('success','post updated successfuly');
    }
    

   public function destroy($id){
    Post::where('id', $id)->delete();
    return to_route('posts.index');
   }

   public function search(Request $request){
    // validation code
    $request->validate([
        'search' => ['required'],
    ]);
    // get data
    //$post_title = request()->search;
    // use route model binding save the past line
    // search data in database 
    $posts = Post::where('description','like','%' . $request->search . '%')->get();
    //return index.blade.php view
    return view('home',['posts'=>$posts]);    
   }

}

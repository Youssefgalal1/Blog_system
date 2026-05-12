<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UsersController extends Controller
{
    //     public function __construct(){
    //     Gate::authorize('admin-control');
    // }
    
    public function index(){
        //1) get users from DB
        $users = User::orderBy('id','DESC')->paginate(15);
        //dd($users);
        //2)  send users to view
        return view('users.index',['users'=>$users]);
    }
    public function posts($id){
        $user = User::findOrFail($id);
        return view('users.posts',compact('user'));
    }
    public function create(){
        return view('users.create');
    }

    public function store(Request $request){
        // 1) validate date
       $data = $request->validate([
            'name'=>['required','string','min:3'],
            'email' => ['required', 'email:rfc,dns', 'unique:users,email'],
            // rfc الشكل الكامل  dns: الدومين مثل gmail  unique:users,email:هو بس في الداتا بيز
            'password' => ['required', Password::defaults()],
            'confirm_password'=>['required', Password::defaults() , 'same:password'],
            'user_type'=>['required','in:admin,writer']
        ]);

        //2) insert data in DB
        // User::create([
        //    'name' => $request->name,
        //    'email' => $request->email,
        //    'password' => $request->password,
        //    'user_type' => $request->user_type,
        // ]);
        User::create($data);
        //3) redirect
        return to_route('users.index')->with('success' , 'data added successfuly');
        //return back()->with('success' , 'data added successfuly');
    }

    public function edit($id){
        //1) get the user data that want to update
        $UserDataFromDB = User::findOrFail($id);
        //2) return edit form
        return view('users.edit',compact('UserDataFromDB'));
    }

    public function update($id, Request $request){
    $user = User::findOrFail($id);
       //1) validate data
       $data = $request->validate([
            'name'=>['required','string','min:3'],
            'email' => ['required', 'email:rfc,dns', Rule::unique('users')->ignore($user->id)],
            // rfc الشكل الكامل  dns: الدومين مثل gmail  unique:users,email:هو بس في الداتا بيز
            'password' => ['nullable', Password::defaults()],
            'confirm_password'=>['nullable', Password::defaults() , 'same:password'],
            'type'=>['required','in:admin,writer']
        ]);
       //2) get value and encrypt password
       //$data-----> assosiative array
       $data['password'] = $request->has('password') ? bcrypt($request->password) : $user->password ;
       //3) insert data 
       unset($data['confirm_password']);
          User::where('id', $id)->update($data);
       //4) redirect to index
       //return back()->with('update','data updated successfuly');
       return to_route('users.index')->with('success','data updated successfuly');
    }

    public function destroy($id){
        // delete recrod from DB
        User::where('id',$id)
        ->delete();
        //redirect to index
        return back()->with('delete' , 'data deleted successfuly');
        //return to_route('users.index');
    }

}

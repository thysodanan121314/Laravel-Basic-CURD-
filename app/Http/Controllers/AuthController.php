<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(){
        if(Auth::check()){
            return redirect()->route('product.index');
        }
        return view('login');
    }
    public function register(){
        if(Auth::check()){
            return redirect()->route('product.index');
        }
        return view('register');
    }
     public function processLogin(Request $request){
        // dd($request->all()); //
        $validator=Validator::make($request->all(),[
            'email'=>'required',
            'password'=>'required',
        ]);
        if($validator->passes()){
             $credentials = [
                 'email' => $request->email,
                 'password' => $request->password,	
             ];
             if(Auth::attempt($credentials)){
                  return redirect()->route('product.index')->with('success','login success');
             }else{
                return redirect()->back()->with('error','invalid Email or Password');
             } 
        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    
    }
    public function registerProcess(Request $request){
      $validator=Validator::make($request->all(),[
        'name'=>'required',
        'email'=>'required',
        'password'=>'required'
      ]);
      if($validator->fails()){
        return redirect()->back()->withErrors($validator)->withInput();
      }else{
        $user=new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);
        $user->save();
        return redirect()->route('auth.login')->with('success','Registration successful. Please login.');
      }
    }
    public function logout(){
       Auth::logout();
       return redirect()->route('auth.login')->with('success','Logout successful');
    }
}

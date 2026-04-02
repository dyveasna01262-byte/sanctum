<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $req){
        $data=$req->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:8'
        ]);
        $data['password']=Hash::make($data['password']);
        User::create($data);
        return responee($data,201,'You register suceess!!');
    }
    public function login(Request $req){
        $data=$req->validate([
            'password'=>'required|min:8',
             'email'=>'required|email',
        ]);
        if(Auth::attempt(['email'=>$data['email'],'password'=>$data['password']])){
            $data['token']=Auth::user()->createToken('token')->plainTextToken;
            return responee($data,200,"login success");
        }else{
            return responee(null,"","password and email not found");
        }
    }
    public function getUser(Request $req){
        $data=User::all();
        return responee($data,200,"get sucess");  
    }
    public function showuser($id){
        $data=User::FindOrFail($id);
        return responee($data,200,'get success');
    }
}

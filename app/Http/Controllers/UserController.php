<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PhoneCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function validate(){
        return [
            'phoneNumber'=> ['required', 'max:11'],
            'code'=> ['nullable', 'max:4'],
            'password'=>['nullable', 'string', 'max:255'],

            'name'=>['nullable', 'string', 'max:255'],
            'family'=>['nullable', 'string', 'max:255'],
            'mainImage'=>['nullable', 'string', 'max:255'],
            'refCode'=>['nullable', 'string', 'max:20'],
            'birthDate'=>['nullable', 'string', 'max:255'],
            'isMarried'=>['nullable', 'string', 'max:255'],
            'job'=>['nullable', 'string', 'max:255'],
            'gender'=>['nullable', 'string', 'max:255'],
            'parentType'=>['nullable', 'string', 'max:255'],
            'parentName'=>['nullable', 'string', 'max:255'],
            'emergencyNumber'=>['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(){
        return [
            'phoneNumber.required'=>'شماره تلفن الزامی است',
            'phoneNumber.max'=>'شماره تلفن باید 11 رقم باشد',
            'code.max'=>'کد باید 4 رقم باشد',
        ];
    }

    public function signup(){
        return view('user.signup');
    }

    public function login(){
        return view('user.login');
    }

    public function store(Request $request){
        $validate = $request->validate(
            $this->validate(),
            $this->messages()
        );
        $password = Hash::make($validate['password']);
        User::upsert([
            'phoneNumber'=>$validate['phoneNumber'],
            'password'=>$password
        ]);
    }

    public function checkCode(Request $request){
        $type = $request->input('type'); // signup | login
        $phoneNumber = $request->input('phoneNumber');
        $code = $request->input('code');
        $user = User::where('phoneNumber', $phoneNumber)->first();
        $phoneCode = PhoneCode::where('phoneNumber', $phoneNumber)->where('code', $code)->first();
        $flag = false;
        if($type == 'signup'){
            if($user){
                return response()->json([$flag, 'شما قبلا ثبت نام کرده اید. لطفا وارد شوید']);
            }
            if(!$phoneCode){
                return response()->json([$flag, 'کد وارد شده نامعتبر']);
            }
            $flag = true;
        }
        if($type == 'login'){
            if(!$user){
                return response()->json([$flag, 'ابتدا ثبت  نام کنید']);
            }
            if(!$phoneCode){
                return response()->json([$flag, 'کد وارد شده نامعتبر']);
            }
            $flag = true;
        }
        return response()->json([$flag, 'خوش آمدید']);
    }

    public function loginToAccount(Request $request){
        $validate = $request->validate(
            $this->validate(),
            $this->messages()
        );
        $phoneNumber = $validate['phoneNumber'];
        
        if(isset($validate['password'])){
            $user = User::where('phoneNumber', $phoneNumber)->first();
            if(!$user || !Hash::check($validate['password'], $user->password)){
                return redirect()->back()->with('error', 'شماره تلفن یا رمز عبور اشتباه است');
            }
            Auth::login($user);
            return to_route('home')->with('message', "{$user->name} عزیز خوش اومدی");
        }
        if(isset($validate['code'])){
            $phoneCode = PhoneCode::where('phoneNumber', $phoneNumber)->where('code', $validate['code'])->first();
            $user = User::where('phoneNumber', $phoneNumber)->first();
            if(!$user || !$phoneCode){
                return redirect()->back()->with('error', 'شماره تلفن یا کد نامعتبر');
            }
            Auth::login($user);
            $phoneCode->delete();
            return to_route('home')->with('message', "{$user->name} عزیز خوش اومدی");
        }
        return redirect()->back()->with('error', 'اطلاعات ورود نامعتبر است');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PhoneCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // helper methods

    private function validate(){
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

    private function messages(){
        return [
            'phoneNumber.required'=>'شماره تلفن الزامی است',
            'phoneNumber.max'=>'شماره تلفن باید 11 رقم باشد',
            'code.max'=>'کد باید 4 رقم باشد',
        ];
    }

    // controller methods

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

    public function sendCode(Request $request){
        $phoneNumber = $request->input('phoneNumber');
        $type = $request->input('type'); // login | signup
        $code = rand(1000, 10000);
        $flag = false;

        if($type == 'login'){
            $user = User::where('phoneNumber', $phoneNumber)->first();
            if($user){

                $flag = true;
                PhoneCode::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);

                $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                    'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                    'Content-Type: application/json'
                ]);
                $payload = [
                    'code' => '7fvdx77gveizxqn',
                    'attributes' => [
                        'activation_code' => $code,
                    ],
                    'recipient' => $request->phoneNumber,
                    'line_number' => '50002178584000',
                    'number_format' => 'english'
                ];
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                $response = curl_exec($ch);

                return response()->json($flag);
            }
            return response()->json($flag);
        }

        if($type == 'signup'){
            $user = User::where('phoneNumber', $phoneNumber)->first();
            if(!$user){

                $flag = true;
                PhoneCode::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);

                $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                    'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                    'Content-Type: application/json'
                ]);
                $payload = [
                    'code' => '7fvdx77gveizxqn',
                    'attributes' => [
                        'activation_code' => $code,
                    ],
                    'recipient' => $request->phoneNumber,
                    'line_number' => '50002178584000',
                    'number_format' => 'english'
                ];
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                $response = curl_exec($ch);

                return response()->json($flag);
            }
            return response()->json($flag);
        }
        
    }
}

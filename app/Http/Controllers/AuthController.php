<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    //register page
    public function register()
    {
        return view('auth.register');
    }
    //store register data
    public function store(Request $request)
    {
       $data= request()->validate([
            'name'=>'required|max:8',
            'username'=>['required',Rule::unique('users','username')],
            'email'=>['required','email',Rule::unique('users','email')],
            'password'=>'required|min:8'
        ]);
        $user=User::create($data);

        auth()->login($user);

        // session()->flash('success','Hello Dear '. $user->name.'! Welcome From my little Blog Area');
        //if you dont want to write with session()->flash() , you can use like this
        return redirect('/')->with('success','Hello Dear'.$user->name .'Welcome From my Little Blog Area');
    }


    //logout
    public function logout(){
        auth()->logout();
        return redirect('/')->with('success','Good Bye');
    }



    //login form
    public function login()
    {
        return view('auth.login');
    }

    //create authenticate
    public function create(Request $request)
    {
        $formData=$request->validate([
            'email' =>['required',Rule::exists('users','email')],
            'password'=>['required','min:8'],
        ],[
            'email.required'=>'This email not has in our system',
        ]);


        if(auth()->attempt($formData))
        {
            return redirect('/')->with('success','Hello, Welcome Back From My little blog Area');
        }
        else{
            return redirect()->back()->withErrors([
                'email'=> 'Your insert data are invalid .Try again next time !!'
            ]);
        }
    }

    //profile show
    public function show()
    {
        return view('profile.show');
    }
    //setting
     public function setting()
    {
        return view('profile.setting');
    }

    //setting updated data store
    public function settingStore(Request $request)
    {
        $request->validate([
                'name' => 'required',
                'username' => ['required', Rule::unique('users','username')->ignore(auth()->id())],
                'email' => ['required', Rule::unique('users','email')->ignore(auth()->id())],
                'dob' => 'required',
                'job' => 'required'
        ]);

       $user=auth()->user();
       if ($user) {
       $user->update([
            'name'=>$request->name,
            'username'=>$request->username,
            'email'=>$request->email,
            'DOB'=>$request->dob,
            'job'=>$request->job
       ]);
        return redirect()->route('profile.show')->with('success','Your Information updated successfully');
    }
     return redirect()->back()->with('error', 'Unable to update profile. User not found.');
    }


    //password change page
    public function passwordChange()
    {
        return view('profile.password-change');
    }

    //invoice list
    public function invoiceList()
    {
        return view('profile.invoice');
    }

    //change email foem
    public function changeEmail()
    {
        return view('profile.change-email');
    }
    //image change
    public function changeImage(Request $request)
    {
        $imagepath=null;
        if($request->hasFile('image'))
        {
            // dd($request->file('image'));
            $imagepath=$request->file('image')->store('profiles','public');

        }

        $user=auth()->user();
        if($user)
        {
        $user->update([
            'avatar'=>$imagepath,
        ]);

        return redirect()->back()->with('success'.'Your profile image uploaded successfully');
        }
         return redirect()->back()->with('error'.'Error occur when your upload your profile image.');

    }


    //change password store
    public function passwordStore(Request $request)
    {
       $request->validate([
            'currentPassword'=>'required',
            'newPassword'=>'required|min:8|confirmed'
       ]);
       $user=auth()->user();

       if(!Hash::check($request->currentPassword ,$user->password))
       {
        return back()->with('error','Your current password is incorrect.');
       }

       $user->update([
            'password'=>Hash::make($request->newPassword),
       ]);

       return back()->with('success','Your Password changed successfully');
    }

    //change password store
    public function changeEmailStore(Request $request)
    {
        $user=auth()->user();
        $request->validate([
            'email'=> 'required|unique:users,email,except,id',
        ]);
        $users=User::where('email',$request->eamil)->first();
        if($users){
            return back()->with('error','This email is already exits.!');
        }

        $user->update([
            'email'=>$request->email,
        ]);
        return back()->with('success','Your email updated successfully!!');
    }
}

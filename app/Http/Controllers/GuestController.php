<?php

namespace App\Http\Controllers;
use Auth;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Login;
use App\Models\Resource;

class GuestController extends Controller
{
    public function guesthome()
    {
        $resources=Resource::all();
       return view('Guest.guesthome',compact('resources'));
    }
    public function MemberLogin()
    {
        return view('Guest.memberlogin');
    }
    public function memberlogin_process(Request $request)
    {
        $request->validate([ 
            'username' => 'required',
           'password' => 'required', // Fixed quote issue here
           ]);
       
        $username=$request->post("username");
        $password=$request->post("password");
        $checklogin=Customer::where(["username"=>$username,"password"=>$password])->get();
        if(count($checklogin)==1)
        {
            $request->session()->put("username",$username);
            $request->session()->put("customerid",$checklogin[0]["customerid"]);
            return redirect()->route('customerhome');
        }
    }
    
//  public function logout(Request $request)
//  {
//   Auth::logout();
// $request->session()->invalidate();
// $request->session()->regenerateToken();
// return redirect('/loginmember');
// }
    //
}

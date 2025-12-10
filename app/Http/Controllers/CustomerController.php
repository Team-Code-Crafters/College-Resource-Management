<?php

namespace App\Http\Controllers;

use App\Mail\UserRegister;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Resource;
use Illuminate\Support\Facades\Mail;

class CustomerController extends Controller
{
    public function customer()
    {
        return view("Guest.customer");
    }
    public function customer_insert(Request $request)
    {
        $request->validate([ 
            'name' => ['required', 'regex:/^[A-Z][a-zA-Z\s]*$/', 'max:50'], // Name validation (first letter capital, spaces allowed, max 50 chars)
            'email' => 'required|email|max:255',
            'contact' => 'required|numeric|digits:10', 
            'username' => 'required|alpha_num|min:5|max:20|unique:customers,username',
            'password' => 'required|string|min:8|max:20', // Fixed quote issue here
            'photo' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048' // Photo validation
        ]);
        

        if ($request->hasFile("photo")) { {
                $image = $request->file('photo');
                $filename = $image->getClientOriginalName();
                $destinationPath = public_path('/uploads');
                $image->move($destinationPath, $filename);
               $customer= Customer::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'contact' => $request->contact,
                    'photo' => $filename,
                    'regdate' => now(),
                    'username' => $request->username,
                    'password' => $request->password,
                ]);
                Mail::to($customer->email)->send(new UserRegister($customer));
                return back()->with('success','Customer registerd and email send successfully');
            }
        }
    }   //
    public function customerhome()
    {
        $category = Category::all();
        return view('Customer.customerhome', compact('category'));
    }
    //
    public function requirementview($categoryid)
    {
        $c = Resource::where('categoryid', $categoryid)->get();
        return view('Customer.requirement', compact('c', 'categoryid'));
    }
    public function resourceview(Request $request)
    {
        $session = $request->session;
        $request->session()->put('avsession', $session);
        $date = $request->date;
        $request->session()->put('datereq', $date);
        echo $categoryid = $request->category;
        $bookedResourceIds = Booking::where('session', $session)
            ->where('requireddate', $date)
            ->pluck('resourceid'); // Get just the resource IDs
        $availableResources = Resource::whereNotIn('resourceid', $bookedResourceIds)
            ->where('categoryid', $categoryid)
            ->get();


        // // Return the view with available resources
        return view('Customer.resourceview', compact('availableResources'));

        //end of new code 
    }
    public function requestbookingview(Request $request, $resouceid)
    {
        $session = $request->session()->get('avsession');
        $date = $request->session()->get('datereq');
        $departments = Department::all();
        $resources = Resource::find($resouceid);
        return view('Customer.resourcebooking', compact('resources', 'departments'));
         //
    }
    public function Viewprofile()
 {

    $customerid = session('customerid');
    $customer = Customer::where('customerid', $customerid)
    ->where('customerid', $customerid)
    ->get();
    return view("Customer.viewprofile",compact('customer')); 
 }
}

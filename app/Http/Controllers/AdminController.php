<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmation;
use App\Models\Booking;
use Auth;
use Illuminate\Http\Request;
use App\models\Category;
use App\models\Customer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
class AdminController extends Controller
{
    public function adminhome()
    {
      $data = DB::table('bookings')
    ->join('resources', 'bookings.resourceid', '=', 'resources.resourceid')
    ->join('categories', 'resources.categoryid', '=', 'categories.categoryid')
    ->select(
        'categories.categoryname as category_name',
        DB::raw('COUNT(bookings.bookingid) as request_count')
    )
    ->groupBy('categories.categoryname')
    ->orderBy('request_count', 'desc')
    ->get();
        return view('Admin.adminhome',compact('data'));
    } 
    public function adminresource()
    {
        $categorys=Category::all();

        return view('Admin.resource',compact('categorys'));
    } 
    
    public function regview()
      {
        $registration=Customer::all();
        return view('Admin.registrationview',compact('registration'));
        
      }
      public function bookingdetails(Request $request)
      {
          $bookings=Booking::all();
          return view('Admin.bookingdetails',compact('bookings'));
      }
      public function bookingsingleview($bookingid){
        $booking=Booking::find($bookingid);
        return view('Admin.Bookingsingleview',compact('booking'));
    }
    public function remark(Request $request)  {
      //dd("haii");
      $booking = Booking::with('customer')->find($request->bookingid);
      $booking->update([
        'remark'=>$request->remark,
        
      ]);
       $customerEmail = $booking->customer->email;
       //dd($customerEmail);
       Mail::to($customerEmail)->send(new BookingConfirmation( $booking));
       return redirect()->route('bookingdetails')->with('success', 'Remark added successfully'.$customerEmail);

    }
public function logout(Request $request)
{
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect('/loginadmin');
}
    //
}

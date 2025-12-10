<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
 
    public function resoursebooking_insert(Request $request)
    {
        if ($request->hasFile("brochure")) { {
                $image = $request->file('brochure');
                $filename = $image->getClientOriginalName();
                $destinationPath = public_path('/uploads');
                $image->move($destinationPath, $filename);
                Booking::create([
                    'resourceid' => $request->resourceid,
                    'customerid' => $request->session()->get('customerid'),
                    'bookingdate' => now(),
                    'session' => $request->session,
                    'requireddate' => $request->date,
                    'purpose' => $request->purpose,
                    'brochure' => $filename,
                    'departmentid' => $request->department,
                    'description' => $request->desc,
                    'status' => 'booked',
                    'remark' => ''
                ]);
            }
            return redirect()->route('customerhome')->with('success', 'Wait for the Confirmation');


        }
    }
    public function bookings(Request $request)
    {
        $bookings=Booking::where('customerid',$request->session()->get('customerid'))->get();
        return view('Customer.booking',compact('bookings'));
    }
   
 //
}

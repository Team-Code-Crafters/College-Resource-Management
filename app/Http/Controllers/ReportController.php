<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use App\Models\Booking;

class ReportController extends Controller
{
    public function datewisereport(Request $request)
    {
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
    
        $resources = Booking::whereBetween('requireddate', [$from_date, $to_date])
                       
                        ->with('resource') // Eager load the related product
                        ->get();
    
        return view('Admin.datewiserequest', compact('resources', 'from_date', 'to_date'));
    }
    public function bookingreport()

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

return view('Admin.mostbooked', compact('data'));


}
}

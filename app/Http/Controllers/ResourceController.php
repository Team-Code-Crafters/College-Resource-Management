<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function adminresource()
    {
        $categorys=Category::all();

        return view('Admin.resource',compact('categorys'));
    } 
    public function resourse_insert(Request $request)
      {
  //validation code

          $request->validate([
          'name' => 'required|string|max:255',
          'categoryid' => 'required|exists:categories,categoryid', // Adjust to match your categories table
          'image1' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          'image2' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
]);

  //end of validation

        $image1=$request->file('image1');
        $image2=$request->file('image2');
        $filename1=$image1->getClientOriginalName();
        $filename2=$image2->getClientOriginalName();
        $destinationPath=public_path('/uploads');
        $image1->move($destinationPath,$filename1);
        $image2->move($destinationPath,$filename2);
        Resource::create([
            'name'=>$request->name,
            'categoryid'=>$request->categoryid,
            'image1'=> $filename1,
            'image2'=> $filename2,
        ]);
        return redirect()->route('resource')->with('success','Succesfully submitted');
      }  
      public function viewresource()
      {
       $resources=Resource::all();
        return view('Admin.viewresource',compact('resources'));
      } 
      public function editresource($resourceid)
      {
        
        $resources=Resource::findOrFail($resourceid);
        return view('Admin.editresource',compact('resources'));
      }
      public function update_resource(Request $request,Resource $resource)
      {
        if($request->hasFile('image1'))
        {
        $image1=$request->file('image1');
        $filename1=$image1->getClientOriginalName();
        $destinationPath=public_path('/uploads');
        $image1->move($destinationPath,$filename1);
        }
        else
        {
          $filename1=$request->oldimage1;
        }
        if($request->hasFile('image2'))
        {
        $image2=$request->file('image2');
        $filename2=$image2->getClientOriginalName();
        $destinationPath=public_path('/uploads');
        $image2->move($destinationPath,$filename2);
        }
        else{
          $filename2=$request->oldimage2;
        }
        $resource->update([
          'name'=>$request->name,
          'image1'=>$filename1,
          'image2'=>$filename2,
        ]);
        return redirect()->route('resource')->with('success','succesfully updated');
       
      }
      public function deleteresource($resourceid)
      {
        $resources=Resource::find($resourceid);
        if ($resources) 
        {
          $resources->delete();
        }
        return redirect()->route('resource')->with('success','succesfully deleted'); 
      }//
      public function categoryview()
      {
        $cat=Category::all();
        return view('Admin.category',compact('cat'));
        
      }
      public function requirement_view(Request $request)
      {
         
          $session=$request->session;
          $date=$request->date;
          $categoryid=$request->categoryid;

          //newcode

// Get all booked resource IDs for the selected session and date
//  $bookedResourceIds = Booking::where('session', $session,'requireddate',$date)->pluck('resourceid'); // Get just the resource IDs

// // Fetch resources that are NOT booked for the selected session and date
// $availableResources = Resource::whereNotIn('resourceid', $bookedResourceIds)
// ->get();

// // Return the view with available resources
// return view('your-view-name', ['resources' => $availableResources]);

          //end of new code 
      }
}

<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function category_insert(Request $request)
  {
    echo $categoryphoto = $request->file('categoryphoto');
    echo $filename = $categoryphoto->getClientOriginalName();
    $destinationPath = public_path('/uploads');
    $categoryphoto->move($destinationPath, $filename);
    Category::create([
      'categoryname' => $request->categoryname,
      'categoryid' => $request->categoryid,
      'categoryphoto' => $filename,
    ]);
    return redirect()->route('categoryview')->with('success', 'Succesfully submitted');
  }
  public function viewcategory()
  {
    $cat = Category::all();
    return view('Admin.categoryview', compact('cat'));
  }
  public function editcategory($categoryid)
  {

    $cat = Category::findOrFail($categoryid);
    return view('Admin.editcategory', compact('cat'));
  }
  public function update_category(Request $request, Category $category)
  {
    if ($request->hasFile('categoryphoto')) {
      $categoryphoto = $request->file('categoryphoto');
      $filename = $categoryphoto->getClientOriginalName();
      $destinationPath = public_path('/uploads');
      $categoryphoto->move($destinationPath, $filename);
    } else {
      $filename = $request->oldcategoryphoto;
    }

    $category->update([
      'categoryname' => $request->name,
      'categoryphoto' => $filename,
    ]);
    return redirect()->route('category')->with('success', 'succesfully updated');

  }
  public function deletecategory($categoryid)
  {
    $cat = Category::find($categoryid);
    if ($cat) {
      $cat->delete();
    }
    return redirect()->route('category')->with('success', 'succesfully deleted');
  }//
  //
}

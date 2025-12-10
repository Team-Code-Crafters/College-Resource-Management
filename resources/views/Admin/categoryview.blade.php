@extends('Layouts.AdminMaster')
@section('content')

<div class="row" style="padding-left:1125px">
<a href="{{route('category')}}" class="btn btn-primary" >Add New</a>

</div><br>
<div class="span12" style="margin-left: 300px;">

    <div id="Person-1" class="box">
        <div class="box-header">
            <i class="icon-user icon-large"></i>
            <h5> category Details</h5>
            

        </div>
        <div class="box-content box-table">
            <table class="table table-hover tablesorter">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>categoryname</th>
                        <th>categoryphoto</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>
@foreach ($cat as $index=>$c)
                    <tr>
                        <td>{{$index+1}}</td>
                        <td>{{$c->categoryname}}</td>
                        <td><img src="/uploads/{{$c->categoryphoto}}" style="width: 100px;height: 100px;"></td>
                        <td>
    <a href="{{route('editcategory',['categoryid'=>$c->categoryid])}}" title="Edit">
        <i class="fa fa-edit" style="font-size: 24px; color: silver;"></i>
    </a>
</td>
<td>
    <a href="{{route('deletecategory',['categoryid'=>$c->categoryid])}}" title="Delete">
        <i class="fa fa-trash" style="font-size: 24px; color: red;"></i>
    </a>
</td>

                    </tr>
                    @endforeach

                </tbody>
                
            </table>
           
        </div>

    </div>
</div>
@endsection
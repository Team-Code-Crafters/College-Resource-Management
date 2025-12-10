@extends('Layouts.AdminMaster')
@section('content')

<div class="row" style="padding-left:1125px">
<a href="{{route('resource')}}" class="btn btn-primary" >Add New</a>

</div><br>
<div class="span12" style="margin-left: 300px;">

    <div id="Person-1" class="box">
        <div class="box-header">
            <i class="icon-user icon-large"></i>
            <h5> Resource Details</h5>
            

        </div>
        <div class="box-content box-table">
            <table class="table table-hover tablesorter">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ResourceName</th>
                        <th>Category</th>
                        <th>Image1</th>
                        <th>Image2</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>
@foreach ($resources as $index=>$r)
                    <tr>
                        <td>{{$index+1}}</td>
                        <td>{{$r->name}}</td>
                        <td>{{$r->category->categoryname}}</td>
                        <td><img src="/uploads/{{$r->image1}}" alt="" style="height: 166px;width: 215px;"></td>
                        <td><img src="/uploads/{{$r->image2}}" alt="" style="height: 166px;width: 215px;"></td>
                        <td>
    <a href="{{route('editresource',['resourceid'=>$r->resourceid])}}" title="Edit">
        <i class="fa fa-edit" style="font-size: 24px; color: green;"></i>
    </a>
</td>
<td>
    <a href="{{route('deleteresource',['resourceid'=>$r->resourceid])}}" title="Delete">
        <i class="fa fa-trash" style="font-size: 24px; color:silver;"></i>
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
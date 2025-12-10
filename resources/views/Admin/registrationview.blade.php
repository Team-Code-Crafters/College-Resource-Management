@extends('Layouts.AdminMaster')
@section('content')

<div class="span12" style="margin-left: 334px;">

    <div id="Person-1" class="box">
        <div class="box-header">
            <i class="icon-user icon-large"></i>
            <h5>View Resource</h5>

        </div>
        <div class="box-content box-table">
            <table class="table table-hover tablesorter">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                     
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Photo</th>
                        <th>Regdate</th>

                    </tr>
                </thead>
                <tbody>
@foreach ($registration as $index=>$r)
                    <tr>
                        <td>{{$index+1}}</td>
                        <td>{{$r->name}}</td>
                        <td>{{$r->contact}}</td>
                        <td>{{$r->email}}</td>
                        <td><img src="/uploads/{{$r->photo}}" alt="" style="width:150px; height:150px;"></td>
                        <td>{{$r->regdate}}</td>
                        
                    </tr>
                    @endforeach

                </tbody>
                
            </table>
           
        </div>

    </div>
</div>
@endsection
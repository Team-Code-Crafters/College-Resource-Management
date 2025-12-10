@extends('Layouts/AdminMaster')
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
                        <th>Resource</th>
                     
                        <th>Customer</th>
                        <th>Requirement Date</th>
                        <th>Session</th>
                        <th>View more</th>

                    </tr>
                </thead>
                <tbody>
@foreach ($bookings as $index=>$b)
                    <tr>
                        <td>{{$index+1}}</td>
                        <td><img src="{{asset('/uploads/'.$b->resource->image1)}}" height="150px" width="150px">
					<br>
				{{$b->resource->name}}</td>
                        <td>{{$b->customer->name}}</td>
                        <td>{{$b->requireddate}}</td>
                        <td>{{$b->session}}</td>
                        <td><a href="{{route('bookingsingleview',['bookingid'=>$b->bookingid])}}" class="btn btn-primary">View more</a></td>
                        
                    </tr>
                    @endforeach

                </tbody>
                
            </table>
           
        </div>

    </div>
</div>
@if(session('success'))
            <script>
                alert('{{session('success')}}');
            </script>
            @endif
@endsection

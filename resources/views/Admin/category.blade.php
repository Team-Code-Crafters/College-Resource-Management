@extends('Layouts.AdminMaster')
@section('content')
<section id="my-account-security-form" class="page container">
            <form id="userSecurityForm" class="form-horizontal" action="{{route('category_insert')}}" method="post" enctype="multipart/form-data">
                @csrf
            <div class="container">

                    <!-- <div class="alert alert-block alert-info">
                        <p>
                            Enter updated security information for your account as desired.  Fields marked with an asterisk
                            are required.
                        </p>
                    </div> -->
                    <div class="row" style="padding-left:200px">
                        <div id="acct-password-row" class="span7">
                            <fieldset>
                                <legend>Category</legend><br>
                                <div class="control-group ">
                                    <label class="control-label">Name<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="current-pass-control" name="categoryname" class="form-control" type="text" value="" autocomplete="false" style="width: 500px;">
                                        <br>
                                        </div>
                                </div>
                        
                                
                                <div class="control-group ">
                                    <label class="control-label">Categoryphoto</label>
                                    <div class="controls">
                                        <input id="challenge-answer-control" name="categoryphoto" class="form-control" type="file" value="" autocomplete="false">

                                        <br>
                                        
                                    </div>
                                </div>
                                
                            </fieldset>
                        </div>
                    </div>
                    <footer id="submit-actions" class="form-actions" style="width: 504px;margin-left: 194px;">
                        <div class="row" style="margin-left: 145px;">
                        <button id="submit-button" type="submit" class="btn btn-primary" name="action" value="CONFIRM">Submit</button>

                        </div>
                        
                    </footer>
                </div>
            </form>
            @if(session('success'))
            <script>
                alert('{{session('success')}}');
                window.location="{{route('categoryview')}}";
            </script>
            @endif
        </section>
        @endsection
    
<!-- @extends('Layouts.AdminMaster')
@section('content')
<div class="row"> -->
    <!-- <div class="col-md-2"></div>
    <div class="col-md-8"> -->
        <!-- <div class="span12" style="margin-left: 320px;">

            <div id="Person-1" class="box">
                <div class="box-header">
                    <i class="icon-user icon-large"></i>
                    <h5> Category Details</h5>

                </div>
                <div class="box-content box-table">
                    <table class="table table-hover tablesorter">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>categoryname</th>
                                <th>categoryphoto</th>


                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cat as $index => $c)
                                <tr>
                                    <td>{{$index + 1}}</td>
                                    <td>{{$c->categoryname}}</td>
                                    <td><img src="/uploads/{{$c->categoryphoto}}" alt="" width="200px" height="200px"></td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div> -->
    <!-- </div>
</div> -->
<!-- @endsection -->
@extends('Layouts.AdminMaster')
@section('content')
<section id="my-account-security-form" class="page container">
            <form id="userSecurityForm" class="form-horizontal" action="{{route('update_resource',$resources->resourceid)}}" method="post" enctype="multipart/form-data">
                @csrf
            <div class="container">

                    <!-- <div class="alert alert-block alert-info">
                        <p>
                            Enter updated security information for your account as desired.  Fields marked with an asterisk
                            are required.
                        </p>
                    </div> -->
                    <div class="row" style="margin-left:200px;">
                        <div id="acct-password-row" class="span7">
                            <fieldset>
                                <legend>Resource</legend><br>
                                <div class="control-group ">
                                    <label class="control-label">Name<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="current-pass-control" name="name" class="span4" type="text" value="{{$resources->name}}" autocomplete="false">

                                    </div>
                                </div>
                        
                                <div class="control-group">
                                    <label for="challengeQuestion" class="control-label">Category</label>
                                    <div class="controls">
                                    <input id="challenge-answer-control" name="image1" class="span5" type="text" readonly value="{{$resources->category->categoryname}}" autocomplete="false">
                                        
                                       
</div>
</div>
                                <div class="control-group ">
                                    <label class="control-label">Image1</label>
                                    <div class="controls">
                                        <input type="hidden" name="oldimage1" value="{{$resources->image1}}">
                                        <img src="/uploads/{{$resources->image1}}" alt="" style="width:150px; height:100px;"></td>
                                        <input id="challenge-answer-control" name="image1" class="span5" type="file" value="" autocomplete="false">

                                    </div>
                                </div>
                                <div class="control-group ">
                                    <label class="control-label">Image2</label>
                                    <div class="controls">
                                    <input type="hidden" name="oldimage2" value="{{$resources->image2}}">
                                    <img src="/uploads/{{$resources->image2}}" alt="" style="width:150px; height:100px;"></td>
                                        <input id="challenge-answer-verify-control" name="image2" class="span5" type="file" value="" autocomplete="false">

                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <footer id="submit-actions" class="form-actions">
                        <button id="submit-button" type="submit" class="btn btn-primary" name="action" value="CONFIRM" style="margin-left:275px;">Submit</button>
                        
                    </footer>
                </div>
            </form>
            @if(session('success'))
            <script>
                alert('{{session('success')}}');
            </script>
            @endif
        </section>
        @endsection
    
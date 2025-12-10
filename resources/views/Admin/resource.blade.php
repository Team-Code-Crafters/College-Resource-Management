@extends('Layouts.AdminMaster')
@section('content')
<section id="my-account-security-form" class="page container">
            <form id="userSecurityForm" class="form-horizontal" action="{{route('resourse_insert')}}" method="post" enctype="multipart/form-data">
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
                                <legend>Resource</legend><br>
                                <div class="control-group ">
                                    <label class="control-label">Name<span class="required">*</span></label>
                                    <div class="controls">
                                        <input id="current-pass-control" name="name" class="form-control" type="text" value="" autocomplete="false" style="width: 500px;">
                                        <br>
                                        @error('name')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                                    </div>
                                </div>
                        
                                <div class="control-group">
                                    <label for="challengeQuestion" class="control-label">Category</label>
                                    <div class="controls">
                                        
                                        <select name="categoryid" id="challenge_question_control" class="form-control" style="width: 513px;">
                                            <option value="">-- Select a Category --</option>
                                            @foreach($categorys as $c)
                                            <option value="{{$c->categoryid}}">
                                                {{$c->categoryname}}
                                           </option>
                                           @endforeach
                                        </select>
                                        <br>
                                        @error('categoryid')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
</div>
</div>
                                <div class="control-group ">
                                    <label class="control-label">Image1</label>
                                    <div class="controls">
                                        <input id="challenge-answer-control" name="image1" class="form-control" type="file" value="" autocomplete="false">

                                        <br>
                                        @error('image1')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                                    </div>
                                </div>
                                <div class="control-group ">
                                    <label class="control-label">Image2</label>
                                    <div class="controls">
                                        <input id="challenge-answer-verify-control" name="image2" class="form-control" type="file" value="" autocomplete="false">


                                        <br>
                                        @error('image2')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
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
                window.location="{{route('viewresource')}}";
            </script>
            @endif
        </section>
        @endsection
    
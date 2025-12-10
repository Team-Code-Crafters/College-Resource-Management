@extends('Layouts.AdminMaster')
@section('content')
<section id="my-account-security-form" class="page container">
    <form id="userSecurityForm" class="form-horizontal" action="{{route('update_category', $cat->categoryid)}}"
        method="post" enctype="multipart/form-data">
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
                        <legend>Category</legend><br>
                        <div class="control-group ">
                            <label class="control-label">Name<span class="required">*</span></label>
                            <div class="controls">
                                <input id="current-pass-control" name="name" class="span4" type="text"
                                    value="{{$cat->categoryname}}" autocomplete="false">

                            </div>
                        </div>

                        <div class="control-group ">
                            <label class="control-label">categoryphoto</label>
                            <div class="controls">
                                <input type="hidden" name="oldcategoryphoto" value="{{$cat->categoryphoto}}">
                                <img src="/uploads/{{$cat->categoryphoto}}" alt="" style="width:150px; height:100px;">
                                </td>
                                <input id="challenge-answer-control" name="categoryphoto" class="span5" type="file"
                                    value="" autocomplete="false">

                            </div>
                        </div>

                    </fieldset>
                </div>
            </div>
            <footer id="submit-actions" class="form-actions">
                <button id="submit-button" type="submit" class="btn btn-primary" name="action" value="CONFIRM"
                    style="margin-left:275px;">Submit</button>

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
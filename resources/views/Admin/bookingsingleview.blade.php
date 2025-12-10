@extends('Layouts.AdminMaster')
@section('content')
<style>
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 50%;
        /* Could be more or less, depending on screen size */
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>
<section id="my-account-security-form" class="page container">

    <div class="container">

        <div class="row" style="padding-left:200px">
            <div class="col-md-6">
                <fieldset>
                    <legend>Customer Details</legend><br>
                    <div class="control-group ">

                        <div class="controls">
                            <span>Customer Name :{{$booking->customer->name}}</span>
                        </div>
                    </div>

                    <div class="control-group ">
                        <div class="controls">
                            <span>Contact : {{$booking->customer->contact}} / {{$booking->customer->email}} </span>
                        </div>
                    </div>

                </fieldset>
            </div>

            <div class="col-md-6">
                <fieldset>
                    <legend>Requirement details</legend><br>
                    <div class="control-group ">

                        <div class="controls">
                            <span>Requirements :{{$booking->resource->category->categoryname}}/
                                {{$booking->resource->name}}/{{$booking->purpose}} </span>
                        </div>
                    </div>

                    <div class="control-group ">
                        <div class="controls">
                            <span>Required Session : {{$booking->requireddate}} / {{$booking->session}} </span>
                        </div>
                    </div>
                    <div class="control-group ">
                        <div class="controls">
                            <a href="{{asset('/uploads/' . $booking->brochure)}}" target="_blank">See brochure</a>
                        </div>
                    </div>
                    <div class="control-group ">
                        <div class="controls">
                            {{$booking->description}}
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

        @if ($booking->remark === null || $booking->remark === '')
            <footer id="submit-actions" class="form-actions" style="width: 504px;margin-left: 194px;">
                <div class="row" style="margin-left: 145px;">
                    <!-- Replacing <a> with <button> to ensure the form is submitted -->
                    <button id="submit-button" class="btn btn-primary" type="button">Add remark</button>
                </div>
            </footer>
        @else
            <footer id="submit-actions" class="form-actions" style="width: 504px;margin-left: 194px;">
                <div class="row" style="margin-left: 145px;">
                     Remark Sent Already
                </div>
            </footer>
        @endif

    </div>

    <!-- The Modal -->
    <div id="myModal" class="modal" style="margin-top:100px;margin-left:0px">

        <!-- Modal content -->
        <div class="modal-content">
            <span class="close">&times;</span>
            <form action="{{route('remark')}}" method="POST">
                @csrf
                <input type="hidden" name="bookingid" value="{{$booking->bookingid}}">
                <label for="">Remark</label>
                <textarea name="remark" style="width:750px"></textarea>
                <br>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>

    </div>

    <script>
        // Get the modal
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("submit-button");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks on the button, open the modal
        btn.onclick = function () {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function () {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

    @if(session('success'))
        <script>
            alert('{{session('success')}}');
            window.location = "{{route('viewresource')}}";
        </script>
    @endif

</section>
@endsection

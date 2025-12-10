@extends('Layouts.CustomerMaster')
@section('content')

<div class="popular page_section">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="section_title text-center">
                    <br><br><br>
                    <h1>Resources</h1>
                </div>
            </div>
        </div>
        <form action="{{route('resoursebooking_insert')}}" method="post" enctype="multipart/form-data">
            @csrf
            <br>
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-md-4">
                            <!-- Session Radio Button -->
                            <div class="form-group">
                                <label>Selected Session: {{ session('avsession') }}</label>
                                <div>
                                    <input type="hidden" id="session1" name="session"
                                        value="{{ session('avsession') }}">
                                    <!-- <label for="session1"></label> -->
                                </div>

                            </div>
                        </div>
                        <div class="col-md-4">

                            <!-- Date Picker -->
                            <div class="form-group">
                                <label for="datePicker">Select Date: {{ session('datereq') }}</label>
                                <input type="hidden" id="datePicker" name="date" value="{{session('datereq')}}"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">

                            <div class="form-group">
                                <label>Selected Resource: {{ $resources->name }}</label>
                                <div>
                                    <input type="hidden" id="categoryid" name="categoryid"
                                        value="{{$resources->category->categoryid}}">
                                    <!-- <label for="session1"></label> -->
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Purpose :</label>
                        <div>
                            <input type="text" name="purpose" class="form-control">
                            <!-- <label for="session1"></label> -->
                        </div>

                    </div>
                    <div class="form-group">
                        <label>Brochure :</label>
                        <div>
                            <input type="file" name="brochure" class="form-control">
                            <!-- <label for="session1"></label> -->
                        </div>

                    </div>
                    <div class="form-group">
                        <label>Department :</label>
                        <div>
                            <select name="department" id="" class="form-control">
                                <option value="">Select Department</option>
                                @foreach ($departments as $dept)
                                <option value="{{$dept->departmentid}}">{{$dept->departmentname}}</option>
                                @endforeach
                            </select>
                            <!-- <label for="session1"></label> -->
                        </div>

                    </div>
                    <div class="form-group">
                        <label>Description :</label>
                        <div>
                            <textarea name="desc" id="" class="form-control"></textarea>
                            <!-- <label for="session1"></label> -->
                        </div>

                    </div>
                    <input type="hidden" name="resourceid" value="{{$resources->resourceid}}">
                    <!-- Submit Button (optional) -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
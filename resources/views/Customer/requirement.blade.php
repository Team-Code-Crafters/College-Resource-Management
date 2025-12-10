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
        <form action="{{route('resourceview')}}" method="post">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!-- Session Radio Button -->
                    <div class="form-group">
                        <label>Select Session:</label>
                        <div>
                            <input type="radio" id="session1" name="session" value="FN">
                            <label for="session1">FN</label>
                        </div>
                        <div>
                            <input type="radio" id="session2" name="session" value="AN">
                            <label for="session2">AN</label>
                        </div>
                        <div>
                            <input type="radio" id="session3" name="session" value="Full Day">
                            <label for="session3">Full Day</label>
                        </div>
                    </div>

                    <!-- Date Picker -->
                    <div class="form-group">
                        <label for="datePicker">Select Date:</label>
                        <input type="date" id="datePicker" name="date" class="form-control" min="{{date('Y-m-d')}}">
                    </div>
                    <input type="hidden" name="category" value="{{$categoryid}}">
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
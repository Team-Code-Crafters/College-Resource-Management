@extends('Layouts.Customermaster')
@section('content')

<div class="popular page_section">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="section_title text-center">
                    <h1>Resources</h1>
                </div>
            </div>
        </div>

        <div class="row course_boxes">

            <!-- Popular Course Item -->
            @foreach ($availableResources as $index => $r)
                <div class="col-lg-4 course_box">
                    <div class="card">
                        <a href="{{route('requestbookingview', ['categoryid' => $r->resourceid])}}"><img class="card-img-top"
                                src="{{asset('/uploads/'.$r->image1)}}" alt="https://unsplash.com/@kellybrito" style="width: 349px;    height: 290px;"></a>
                        <div class="card-body text-center">
                            <div class="card-title"><a href="courses.html">{{$r->name}}</a></div>
                            <div class="card-text"></div>
                        </div>
                        <div class="price_box d-flex flex-row align-items-center">
                            <div class="course_author_image">
                                <img src="{{asset('/uploads/'.$r->image2)}}" alt="https://unsplash.com/@mehdizadeh">
                            </div>
                            <div class="course_author_name"><span></span></div>
                            <div class="course_price d-flex flex-column align-items-center justify-content-center">
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
</div>

@endsection
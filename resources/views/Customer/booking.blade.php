@extends('Layouts/CustomerMaster')
@section('content')

<br>
<br>
<br>
<br>
<br>
<br>


<!-- <p>Sort Table Rows by Clicking on the Table Headers - Ascending and Descending (jQuery)</p> -->
<div class="container">
	
	<div class="table">
		<div class="table-header">
			<div class="header__item"><a id="name" class="filter__link" href="#">Resource </a></div>
			<div class="header__item"><a id="wins" class="filter__link filter__link--number" href="#">Brochure </a></div>
			<div class="header__item"><a id="draws" class="filter__link filter__link--number" href="#">Requirement Date</a></div>
			<div class="header__item"><a id="losses" class="filter__link filter__link--number" href="#">Session</a></div>
			<div class="header__item"><a id="total" class="filter__link filter__link--number" href="#">Description</a></div>
		</div>
		<div class="table-content">	
			@foreach ($bookings as $b)
			
			<div class="table-row">		
				<div class="table-data">
				<img src="{{asset('/uploads/'.$b->resource->image1)}}" height="150px" width="150px">
					<br>
				{{$b->resource->name}}</div>
				<div class="table-data"><img src="{{asset('/uploads/'.$b->brochure)}}" height="150px" width="150px"></div>
				<div class="table-data">{{$b->requireddate}}</div>
				<div class="table-data">{{$b->session}}</div>
				<div class="table-data">{{$b->description}}</div>
			</div>
			@endforeach
			
		</div>	
	</div>
</div>

<br>
<style>
	@import url("https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,700");
*, *:before, *:after {
  box-sizing: border-box;
}

body {
  padding: 24px;
  font-family: "Source Sans Pro", sans-serif;
  margin: 0;
}

h1, h2, h3, h4, h5, h6 {
  margin: 0;
}

.container {
  max-width: 1000px;
  margin-right: auto;
  margin-left: auto;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

.table {
  width: 100%;
  border: 1px solid #EEEEEE;
}

.table-header {
  display: flex;
  width: 100%;
  background: #000;
  padding: 18px 0;
}

.table-row {
  display: flex;
  width: 100%;
  padding: 18px 0;
}
.table-row:nth-of-type(odd) {
  background: #EEEEEE;
}

.table-data, .header__item {
  flex: 1 1 20%;
  text-align: center;
}

.header__item {
  text-transform: uppercase;
}

.filter__link {
  color: white;
  text-decoration: none;
  position: relative;
  display: inline-block;
  padding-left: 24px;
  padding-right: 24px;
}
.filter__link::after {
  content: "";
  position: absolute;
  right: -18px;
  color: white;
  font-size: 12px;
  top: 50%;
  transform: translateY(-50%);
}
.filter__link.desc::after {
  content: "(desc)";
}
.filter__link.asc::after {
  content: "(asc)";
}
</style>

<!-- Services -->


@endsection
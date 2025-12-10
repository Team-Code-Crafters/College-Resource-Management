@extends('Layouts.GuestMaster')
@section('content')
<link rel="stylesheet" type="text/css" href="{{asset('Guest/styles/contact_responsive.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('Guest/styles/contact_styles.css')}}">

<div class="home">
		<div class="home_background_container prlx_parent">
			<div class="home_background prlx" style="background-image:url({{asset('Guest/images/contact_background.jpg')}})"></div>
		</div>
		<div class="home_content">
			<h1>REGISTRATION</h1>
		</div>
	</div>

	<!-- Contact -->

	<div class="contact">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					
					<!-- Contact Form -->
					<div class="contact_form">
						<div class="contact_title">Get in touch</div>

						<div class="contact_form_container">
							<form action="{{route('customer_insert')}}" method="post" enctype="multipart/form-data" >
								@csrf
								<input id="contact_form_name" class="input_field contact_form_name" type="text" placeholder="Name" required="required" name="name" data-error="Name is required.">
								@error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

								<input id="contact_form_name" class="input_field contact_form_name" type="text" placeholder="Contact" required="required" name="contact"data-error="Name is required.">
								@error('contact')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

								<input id="contact_form_name" class="input_field contact_form_name" type="text" placeholder="Username" required="required" name="username"data-error="Name is required.">
								@error('username')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

								<input id="contact_form_name" class="input_field contact_form_name" type="password" placeholder="Password" required="required" name="password"data-error="Name is required.">
								@error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror


								<input id="contact_form_email" class="input_field contact_form_email" type="email" placeholder="E-mail" required="required" name="email" data-error="Valid email is required.">
								@error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

								<input id="contact_form_email" class="input_field contact_form_email" type="file" placeholder="photo" required="required" name="photo" data-error="Valid email is required.">
								@error('filename')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

<br>
								<button id="contact_send_btn" type="submit" class="contact_send_btn trans_200" value="Submit">Sign up</button>
							</form>
						</div>
					</div>
						
				</div>

			
			</div>

			<!-- Google Map -->

			

		</div>
	</div>
	@if(session('success'))
            <script>
                alert('{{session('success')}}');
            </script>
            @endif

        @endsection
    
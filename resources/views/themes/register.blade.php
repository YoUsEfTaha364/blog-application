@extends("themes.master")

@section("title","register")



@section("content")


  <!--================ Hero sm banner start =================-->  
      @include("themes.partials.hero",["title"=>"Register"])
  <!--================ Hero sm banner end =================-->  


  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <form action="{{route("register.post")}}" class="form-contact contact_form"  method="post" novalidate="novalidate">
            @csrf
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <input class="form-control border" name="name" type="text" placeholder="Enter your name">
                </div>
                <div class="form-group">
                  <input class="form-control border" name="email" type="email" placeholder="Enter email address">
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <input class="form-control border" name="password"  type="password" placeholder="Enter your password">
                </div>
                <div class="form-group">
                  <input class="form-control border" name="password_confirmation" type="password" placeholder="Enter your password confirmation">
                </div>
              </div>
            </div>
            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Register</button>
            </div>
            <div class="form-group text-center text-md-right mt-3">
              <a href="{{route("login")}}">Registered?</a> 
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
	<!-- ================ contact section end ================= -->

@endsection
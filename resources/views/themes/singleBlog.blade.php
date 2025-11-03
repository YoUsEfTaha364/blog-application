@extends("themes.master")

@section("title",$blog->name)





  @section("content")

  

  <!--================ Hero sm Banner start =================-->        
    @include("themes.partials.hero",["title"=>$blog->name])
  <!--================ Hero sm Banner end =================-->      
  

  <!--================ Start Blog Post Area =================-->

  <section class="blog-post-area section-margin">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
            <div class="main_blog_details">
                <img class="img-fluid" src="{{asset("storage/blogs/$blog->image")}}" alt="">
                <a href="#"><h4>{{ $blog->name }}</h4></a>
                <div class="user_details">
                  <div class="float-right mt-sm-0 mt-3">
                    <div class="media">
                      <div class="media-body">
                        <h5>{{$blog->user->name}}</h5>
                        <p>{{ $blog->created_at }}</p>
                      </div>
                      <div class="d-flex">
                        <img width="42" height="42" src="{{asset("assets")}}/img/avatar.png" alt="">
                      </div>
                    </div>
                  </div>
                </div>
                <p>{{ $blog->description }}</p>
              </div>
          
              <div class="comments-area">
                  <h4>{{count($blog->comments) }} Comments</h4>
            



  @if(count($blog->comments) >0)
     @foreach ( $blog->comments as $comment )
      
                  <div class="comment-list">
                      <div class="single-comment justify-content-between d-flex">
                          <div class="user justify-content-between d-flex">
                              <div class="thumb">
                                  <img src="{{asset("assets")}}/img/avatar.png" width="50px">
                              </div>
                              <div class="desc">
                                  <h5><a href="#">{{ $comment->name }}</a></h5>
                                  <p class="date">{{ $comment->created_at }} </p>
                                  <p class="comment">
                                     {{ $comment->message }}
                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>	
     @endforeach
     @endif








                  <div class="comment-list">
                      <div class="single-comment justify-content-between d-flex">
                          <div class="user justify-content-between d-flex">
                              <div class="thumb">
                                  <img src="{{asset("assets")}}/img/avatar.png" width="50px">
                              </div>
                              <div class="desc">
                                  <h5><a href="#">Ina Hayes</a></h5>
                                  <p class="date">December 4, 2017 at 3:12 pm </p>
                                  <p class="comment">
                                      Never say goodbye till the end comes!
                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>                                        				
              </div>

              <div class="comment-form">
                  <h4>Leave a Reply</h4>
                        @if (session('createComment'))
    <div class="alert alert-success">
        {{ session('createComment') }}
    </div>
@endif
                  <form action="{{ route("comments.store",["id"=>$blog->id]) }}" method="post">
                    @csrf
                      <div class="form-group form-inline">
                       
                        <div class="form-group col-lg-6 col-md-6 name">
                           @error("name")
                        <span style="color: red">{{ $message }}</span>
                        @enderror
                          <input value="{{ old("name") }}" name="name" type="text" class="form-control" id="name" placeholder="Enter Name" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Name'">
                        </div>
                         
                        <div  class="form-group col-lg-6 col-md-6 email">
                           @error("email")
                        <span style="color: red">{{ $message }}</span>
                        @enderror
                          <input value="{{ old("email") }}" name="email" type="email" class="form-control" id="email" placeholder="Enter email address" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'">
                        </div>										
                      </div>
                       
                      <div class="form-group">
                         @error("subject")
                        <span style="color: red">{{ $message }}</span>
                        @enderror
                          <input value="{{ old("subject") }}" name="subject" type="text" class="form-control" id="subject" placeholder="Subject" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Subject'">
                      </div>
                       
                      <div class="form-group">
                         @error("message")
                        <span style="color: red">{{ $message }}</span>
                        @enderror
                          <textarea name="message" class="form-control mb-10" rows="5" name="message" placeholder="Messege" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Messege'" required="">{{ old("message") }}</textarea>
                      </div>
                  

                      <button class="button submit_btn" type="submit">Post Comment	</button>
                  </form>
                  
              </div>
        </div>
           

        <!-- Start Blog Post Siddebar -->
        <div class="col-lg-4 sidebar-widgets">
          <div class="widget-wrap">
            <div class="single-sidebar-widget newsletter-widget">
              <h4 class="single-sidebar-widget__title">Newsletter</h4>
              <div class="form-group mt-30">
                <div class="col-autos">
                  <input type="text" class="form-control" id="inlineFormInputGroup" placeholder="Enter email" onfocus="this.placeholder = ''"
                    onblur="this.placeholder = 'Enter email'">
                </div>
              </div>
              <button class="bbtns d-block mt-20 w-100">Subcribe</button>
            </div>

            <div class="single-sidebar-widget post-category-widget">
              <h4 class="single-sidebar-widget__title">Catgory</h4>
              <ul class="cat-list mt-20">
                <li>
                  <a href="#" class="d-flex justify-content-between">
                    <p>Technology</p>
                    <p>(03)</p>
                  </a>
                </li>
                <li>
                  <a href="#" class="d-flex justify-content-between">
                    <p>Software</p>
                    <p>(09)</p>
                  </a>
                </li>
                <li>
                  <a href="#" class="d-flex justify-content-between">
                    <p>Lifestyle</p>
                    <p>(12)</p>
                  </a>
                </li>
                <li>
                  <a href="#" class="d-flex justify-content-between">
                    <p>Shopping</p>
                    <p>(02)</p>
                  </a>
                </li>
                <li>
                  <a href="#" class="d-flex justify-content-between">
                    <p>Food</p>
                    <p>(10)</p>
                  </a>
                </li>
              </ul>
            </div>

            <div class="single-sidebar-widget popular-post-widget">
              <h4 class="single-sidebar-widget__title">Recent Post</h4>
              <div class="popular-post-list">
                <div class="single-post-list">
                  <div class="thumb">
                    <img class="card-img rounded-0" src="{{asset("assets")}}/img/blog/thumb/thumb1.png" alt="">
                    <ul class="thumb-info">
                      <li><a href="#">Adam Colinge</a></li>
                      <li><a href="#">Dec 15</a></li>
                    </ul>
                  </div>
                  <div class="details mt-20">
                    <a href="blog-single.html">
                      <h6>Accused of assaulting flight attendant miktake alaways</h6>
                    </a>
                  </div>
                </div>
                <div class="single-post-list">
                  <div class="thumb">
                    <img class="card-img rounded-0" src="{{asset("assets")}}/img/blog/thumb/thumb2.png" alt="">
                    <ul class="thumb-info">
                      <li><a href="#">Adam Colinge</a></li>
                      <li><a href="#">Dec 15</a></li>
                    </ul>
                  </div>
                  <div class="details mt-20">
                    <a href="blog-single.html">
                      <h6>Tennessee outback steakhouse the
                        worker diagnosed</h6>
                    </a>
                  </div>
                </div>
                <div class="single-post-list">
                  <div class="thumb">
                    <img class="card-img rounded-0" src="{{asset("assets")}}/img/blog/thumb/thumb3.png" alt="">
                    <ul class="thumb-info">
                      <li><a href="#">Adam Colinge</a></li>
                      <li><a href="#">Dec 15</a></li>
                    </ul>
                  </div>
                  <div class="details mt-20">
                    <a href="blog-single.html">
                      <h6>Tennessee outback steakhouse the
                        worker diagnosed</h6>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- End Blog Post Siddebar -->
      </div>
    
  </section>

  <!--================ End Blog Post Area =================-->

  @endsection
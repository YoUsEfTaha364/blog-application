
     
 @php
 use App\Models\Category;
 use App\Models\Blog;
  $categories=Category::get();
  $recentBlogs=Blog::orderBy("created_at","desc")->take(3)->get();


 @endphp
 


<div class="col-lg-4 sidebar-widgets">
              <div class="widget-wrap">
                <div class="single-sidebar-widget newsletter-widget">
                  <h4 class="single-sidebar-widget__title">Newsletter</h4>
                  <div class="form-group mt-30">
                    <div class="col-autos">
                      @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif
                      @error("email")
                      <span style="color: red">{{ $message }}</span>
                      @enderror
                      <form action="{{ route("subscriber.store") }}" method="post">
                        @csrf
                      <input value="{{ old("email") }}" type="text" name="email" class="form-control" id="inlineFormInputGroup" placeholder="Enter email" onfocus="this.placeholder = ''"
                        onblur="this.placeholder = 'Enter email'">
                        <button class="bbtns d-block mt-2 w-100">Subcribe</button>
                        </form>
                    </div>
                  </div>
                  
                </div>


                <div class="single-sidebar-widget post-category-widget">
                  <h4 class="single-sidebar-widget__title">Catgory</h4>
                  <ul class="cat-list mt-20">
                    
                    @foreach ($categories as $category )
                     <li>
                      <a href="#" class="d-flex justify-content-between">
                        <p>{{$category->name}}</p>
                        <p>({{ count($category->blogs) }})</p>
                      </a>
                    </li>
                    @endforeach
                   
                  </ul>
                </div>

                <div class="single-sidebar-widget popular-post-widget">
                  <h4 class="single-sidebar-widget__title">Recent Post</h4>
                  <div class="popular-post-list">
                   
      @foreach ($recentBlogs as $blog )
         <div class="single-post-list">
                      <div class="thumb">
                        <img class="card-img rounded-0" src="{{asset("storage/blogs/$blog->image")}}" alt="">
                        <ul class="thumb-info">
                          <li><a href="{{ route("blogs.show",["blog"=>$blog]) }}">{{ $blog->user->name }}</a></li>
                          <li><a href="#">{{ $blog->created_at }}</a></li>
                        </ul>
                      </div>
                      <div class="details mt-20">
                        <a href="blog-single.html">
                          <h6>{{ $blog->name }}</h6>
                        </a>
                      </div>
                    </div>
      @endforeach


                    </div>
                  </div>
                </div>
              </div>
          </div>
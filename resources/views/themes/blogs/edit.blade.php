@extends("themes.master")

@section("title","Edit Blog")



@section("content")


  <!--================ Hero sm banner start =================-->  
      @include("themes.partials.hero",["title"=>"Edit blog  $blog->name "])
  <!--================ Hero sm banner end =================-->  


  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
                                @if (session('createBlog'))
    <div class="alert alert-success">
        {{ session('createBlog') }}
    </div>
@endif
                           @if (session('updateBlog'))
    <div class="alert alert-success">
        {{ session('updateBlog') }}
    </div>
@endif
          <form enctype="multipart/form-data" action="{{route("blogs.update",["blog"=>$blog])}}" class="form-contact contact_form"  method="post" novalidate="novalidate">
            @csrf
            @method("put")
            @error("name")
            <span style="color: red">{{ $message }}</span>
            @enderror
               <div class="form-group">
                  <input value="{{ $blog->name }}" class="form-control border" name="name" type="text" placeholder="Enter blog name">
                </div>
                    @error("image")
            <span style="color: red">{{ $message }}</span>
            @enderror
                  <div class="form-group">
                  <input class="form-control border" name="image" type="file" placeholder="Enter email address">
                </div>
              @error("category_id")
            <span style="color: red">{{ $message }}</span>
            @enderror
               <div class="form-group">
                  <select   class="form-control border" name="category_id" >
                    <option value="">choose category</option>
                    @foreach ($categories as $category )
                    <option @if ($category->id == $blog->category->id)
                     {{ "selected" }}
                    @endif value="{{ $category->id }}">{{$category->name}}</option>
                    @endforeach
                  </select>
                </div>
               
            
                   @error("description")
            <span style="color: red">{{ $message }}</span>
            @enderror
                <div class="form-group">
                  <textarea rows="4" cols="151" name="description" type="text" placeholder="Enter blog description ">{{ $blog->description }}</textarea>
                </div>
              
            
            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Update</button>
            </div>
            
             
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
	<!-- ================ contact section end ================= -->

@endsection
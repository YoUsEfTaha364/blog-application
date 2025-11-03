@extends("themes.master")

@section("title","myBlogs")



@section("content")


  <!--================ Hero sm banner start =================-->  
      @include("themes.partials.hero",["title"=>"myBlogs"])
  <!--================ Hero sm banner end =================-->  


  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
                                     @if (session('deleteBlog'))
    <div class="alert alert-success">
        {{ session('deleteBlog') }}
    </div>
@endif
        <table class="table">
  <thead>
    <tr>
      
      <th scope="col">Name</th>
      <th scope="col">category</th>
      <th scope="col">edit</th>
      <th scope="col">delete</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ($blogs as $blog )
     <tr>
      <td><a href="{{ route("blogs.show",["blog"=>$blog]) }}">{{$blog->name}}</a>
      </td>


      <td>{{$blog->category->name}}</td>

      <td> <a href="{{ route("blogs.edit",$blog) }}" class="btn btn-sm btn-primary mr-2">Edit</a>
      </td>


      <td>
         <form method="post" action="{{ route("blogs.destroy",["blog"=>$blog]) }}">
          @csrf
          @method("delete")
        <button class="btn btn-danger btn-primary mr-2" type="submit">delete</button>
        </form>
      </td>
      
    </tr>
    @endforeach
    
    
    
  </tbody>
</table>
        </div>
      </div>
    </div>
  </section>
	<!-- ================ contact section end ================= -->

@endsection
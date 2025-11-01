<!DOCTYPE html>
<html lang="en">
  @include("themes.partials.head")
<body>
  <!--================Header Menu Area =================-->
   @include("themes.partials.header")
  <!--================Header Menu Area =================-->
  
    <!--================Hero Banner end =================-->  


    <!--================ Blog slider start =================-->  
    @yield("content")
    <!--================ End Blog Post Area =================-->
 

  <!--================ Start Footer Area =================-->
  @include("themes.partials.footer")
  <!--================ End Footer Area =================-->

 @include("themes.partials.scripts")
</body>
</html>
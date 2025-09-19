<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>A Zin's Blog</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    <style>
        .ck-powered-by {
    display: none !important;
}
.hero-img {
    border: none; /* Remove any border */
    border-radius: 15px; /* Optional: rounded corners */
    box-shadow: 0 10px 20px rgba(0,0,0,0.25), 0 6px 6px rgba(0,0,0,0.22); /* 3D shadow */
    transform: perspective(1000px) rotateY(-10deg) rotateX(5deg); /* Subtle 3D rotation */
    transition: transform 0.3s, box-shadow 0.3s; /* Smooth hover effect */
}

.hero-img:hover {
    transform: perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1.05); /* Hover effect */
    box-shadow: 0 15px 25px rgba(0,0,0,0.35), 0 10px 10px rgba(0,0,0,0.3);
}

    </style>
    <link
      href="{{asset('css/bootstrap.min.css')}}"
      rel="stylesheet"

      crossorigin="anonymous"
    />
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body id="home" >
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-2 mt-3">
               <ul class="list-group mt-5">
                   <a href="{{route('admin.index')}}"> <li class="list-group-item">Dashboard</li></a>
                   <a href="{{route('blogs.create')}}"> <li class="list-group-item">Blog Create</li></a>
                </ul>
            </div>
            <div class="col-md-8">
                {{$slot}}
            </div>
        </div>
    </div>
 <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
   <script>
    ClassicEditor
        .create( document.querySelector( '.editor' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
  </body>
</html>




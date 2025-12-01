<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
         html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        body {
            display: flex;
            flex-direction: column;
        }


        .main-content {
            flex: 1;
        }



        .custom-bg {
        background-color: #109107ff;
        color: black;
        padding: 20px;
        margin-bottom: 20px;  
        }
    </style>
    
    <title>Portofolilo</title>
  </head>
  <body>
    
    @hasSection('no-navbar')
       
    @else
        @include('layouts.navbar')
    @endif


    <div class="container-fluid h-100 main-content">
        <!-- isi konten -->
            @yield('content')
    </div>
    <div class="">
    @hasSection('no-footer')
        {{-- Footer dinonaktifkan --}}
    @else
        @include('layouts.footer')
    @endif
    </div>

  </body>
</html>
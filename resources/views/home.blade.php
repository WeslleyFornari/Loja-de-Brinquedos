<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Home</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.css">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v5.15.4/css/all.css">  
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>
    <!-- <link rel="stylesheet" href="{{ asset('build/assets/app-bd25670c.css') }}">  -->
    @vite(['resources/scss/app.scss'])
</head>

<body>
    <div id="tudo" style=" overflow-x: hidden;">
        <main>
           <div class="row">
            <div class="col-6">
                <a href="{{ route('facilitrip.index') }}">Facilitrip</a>
            </div>
            <div class="col-6">
                <a href="{{route('facilitoy.index')}}">Facilitoy</a>
            </div>
           </div>
        </main>
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="description" content=""/>
    <meta name="author" content=""/>
    <title>{{$title ?? 'Course'}}</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico"/>
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="/front/css/styles.css" rel="stylesheet"/>
</head>
<body>
@include('front.components.header')
@stack('banner')

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            @yield('content')
        </div>
        @stack('sidebar')
    </div>
</div>
@include('front.components.footer')
</body>
</html>
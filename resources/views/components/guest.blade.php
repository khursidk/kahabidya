<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>mahabidya </title>

    <!-- Meta -->
    <meta name="description" content="mahabidya  ">
    <meta property="og:title" content="mahabidya ">
    <meta property="og:description" content="mahabidya  ">
    <meta property="og:type" content="Website">
    <link rel="shortcut icon" href="{{asset('admin/assets/images/favicon.svg')}}">

    
    <link rel="stylesheet" href="{{asset('admin/assets/fonts/remix/remixicon.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/css/main.min.css')}}">

   
    <link rel="stylesheet" href="{{asset('admin/assets/vendor/overlay-scroll/OverlayScrollbars.min.css')}}">
  </head>

  <body>


  <body class="login-bg">

    <!-- Container starts -->
    {{$slot}}
    <!-- Container ends -->

    <script>
  document.getElementById('togglePassword').addEventListener('click', function () {
    var pwd = document.getElementById('pwd');
    var icon = this.querySelector('i');
    if (pwd.type === 'password') {
      pwd.type = 'text';
      icon.classList.remove('ri-eye-line');
      icon.classList.add('ri-eye-off-line');
    } else {
      pwd.type = 'password';
      icon.classList.remove('ri-eye-off-line');
      icon.classList.add('ri-eye-line');
    }
  });
</script>
  </body>


 </html>
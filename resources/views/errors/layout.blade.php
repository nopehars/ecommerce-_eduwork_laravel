<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/error_style.css') }}">
  </head>

  <body>
    <div id="wrapper">
      <div id="error403">
        <h1>@yield('code')</h1>
      </div>
      <h2 class="subtitle">@yield('message')</h2>
      <p class="subtitle">@yield('description')</p>
      
      <div class="button-wrapper">
        <a class="back" href="{{ route('home') }}">⬅️ Back to Home</a>
      </div>
    </div>
  </body>
</html>

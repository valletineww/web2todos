<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mb-3">
        <h1>Ini Dashboard</h1>

        @if (Auth::check())
        <h1>Welcome, {{ Auth::user()->name }}</h1>

        @if (Auth::user()->group == "user")
             <a href="todo">Todo</a>
        @endif

       <a href="/user/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Logout
</a>

<form id="logout-form" action="/user/logout" method="POST" style="display:none;">
    @csrf
</form>

    @else
        <h1>Welcome, Guest</h1>
        <a href="/user/login">Login</a>
        <a href="/user/register">Register</a>
    @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
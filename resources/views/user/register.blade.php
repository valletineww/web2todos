<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Astro v5.9.2">
  <title>Register</title>
  <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/sign-in/">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <script src="/docs/5.3/assets/js/color-modes.js"></script>
  <link href="/docs/5.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr">
      
        <meta name="theme-color" content="#712cf9">

</head>

<body class="container d-flex align-items-center py-4 bg-body-tertiary">
  
  

  <main class="form-signin w-100 m-auto">
    <form method="POST" action="/user/register/store">
          @csrf 
      <h1 class="h3 mb-3 fw-normal">Register</h1>
       <div class="form-floating">
        <input type="text" class="form-control mb-3" id="floatingPassword" 
        name= "name" placeholder="Masukan Nama">
        <label for="floatingInput">Name</label>
      </div>
      
      <div class="form-floating">
        <input type="email" class="form-control mb-3" id="floatingInput"
         name= "email" placeholder="Masukan Email">
        <label for="floatingInput">Email</label>
      </div>
      
      <div class="form-floating">
        <input type="password" class="form-control mb-3" id="floatingPassword" 
        name= "password" placeholder="Masukan Password">
        <label for="floatingPassword">Password</label>
      </div>

      

      <button class="btn btn-primary w-100 py-2" type="submit">Register</button>
    </form>
  </main>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>

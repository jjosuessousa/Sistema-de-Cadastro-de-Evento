<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title')</title>
        <!-- fonte do google -->
         <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto" rel="stylesheet">


        <!-- css bootstrap-->
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        



        <!-- css da aplicaçao -->
        <link rel="stylesheet" href="/css2/style.css">
         <script src="/js/script.js"></script>

    </head>
    <body>
      <header>
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a href="/" class="navbar-brand">
      <img src="/img/logo.jpg" alt="events">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" 
      aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/events/create">Eventos</a></li>
        <li class="nav-item"><a class="nav-link" href="/events/create">Criar Eventos</a></li>
        <li class="nav-item"><a class="nav-link" href="/login">Entrar</a></li>
        <li class="nav-item"><a class="nav-link" href="/register">Cadastrar</a></li>
      </ul>
    </div>
  </div>
</nav>

      </header>
       <div class="container-fluid">
        <div class="row">
          @if(session('msg'))
            <p class="msg">{{session('msg')}}</p>
           @endif
            @yield('content')

        </div>
       </div>
       <footer>
         <p> HDC Events &copy; 2025</p>
       </footer>
       <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    </body>
</html>

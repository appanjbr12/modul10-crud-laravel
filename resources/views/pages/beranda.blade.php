   <!doctype html>
   <html lang="en">
   <head>
       <meta charset="utf-8">
       <meta name="viewport" content="width=device-width, initial-scale=1">
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
       <title>Beranda</title>
   </head>
   <body>
       {{-- NAVBAR --}}
       <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
           <div class="container">
               <a class="navbar-brand" href="#">Belajar Laravel 12</a>
               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                   aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                   <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarNav">
                   <ul class="navbar-nav ms-auto">
                       <li class="nav-item">
                           <a class="nav-link active" aria-current="page" href="/">Beranda</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/about">Tentang Kami</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/contact">Contact</a>
                       </li>
                   </ul>
               </div>
           </div>
       </nav>

       <div class="container mt-3">
           <h1>Selamat Datang di Halaman Beranda</h1>
       </div>

       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
   </body>
   </html>
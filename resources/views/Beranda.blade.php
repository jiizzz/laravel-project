<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    @include('layouts.header')
<main>
<div class="jumbotron text-center ">
    <img src="img/profile.jpg" alt="profile" width="200" class="rounded-circle img-thumbnail">
    <h1 class="display-4">Muchamad Azil Muarif</h1>
    <p class="lead">Mahasiswa</p>  <p>Nama saya Muchamad Azil Muarif, biasa dipanggil Azil. Saya lahir di Wonosobo, 10 Desember 2004.
    Saya adalah anak pertama dari dua bersaudara. Saat ini saya berusia 20 tahun dan sedang menempuh pendidikan di Universitas Sains 
    Al-Qur'an Wonosobo, jurusan Teknik Informatika. Saya memiliki minat yang besar dalam bidang teknologi dan pemrograman.</p>
    
</div>
</main>
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

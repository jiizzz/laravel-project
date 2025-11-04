<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
    <link rel="stylesheet" href="css/style.css">   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    @include('layouts.header')
<main>   
<section id="datadiri">
    <div class="container">
    <div class="row text-center mb-3">
        <div class="col">
        <h2>About Me</h2>
        </div>
        </div>
        <div class="row justify-content-center fs-6 text-center">
        <div class="col-md-4">
        <p>Nama saya Muchamad Azil Muarif, biasa dipanggil Azil. Saya lahir di Wonosobo, 10 Desember 2004. 
        Saya adalah anak pertama dari dua bersaudara. Saat ini saya berusia 20 tahun dan sedang menempuh
        pendidikan di Universitas Sains Al-Qur'an Wonosobo, jurusan Teknik Informatika. 
        Saya memiliki minat yang besar dalam bidang teknologi dan pemrograman.</p>
        </div>
        <div class="col-md-4">
        <p>Saya bercita-cita untuk menjadi seorang profesional di bidang teknologi informasi, khususnya dalam pengembangan perangkat lunak.
        Saya ingin berkontribusi dalam menciptakan solusi teknologi yang inovatif dan bermanfaat bagi masyarakat.</p>
        </div>
        </div>
</section>
</main>
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

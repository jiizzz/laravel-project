<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
    <a class="navbar-brand" href="/">Muchamad Azil Muarif | Mahasiswa</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="/">Homepage</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="datadiri">About Me</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="aktivitas">Aktivity</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="kontak">Contact Me</a>
        </li>
        <li class="nav-item">
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="nav-link btn btn-link" style="padding:0;border:none;background:none;">
            Log out
        </button>
    </form>
</li>
        </ul>
    </div>
</div>
</nav>
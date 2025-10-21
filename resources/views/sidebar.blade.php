<div class="sidebar d-flex flex-column flex-shrink-0">
    <div class="sidebar-header">
        <a href="/" class="d-flex align-items-center text-white text-decoration-none">
            <i class="bi bi-buildings-fill fs-4 me-2"></i>
            <span class="fs-5">Admin Akademik</span>
        </a>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ url('/dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/jurusan') }}" class="nav-link {{ Request::is('jurusan*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> Jurusan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/program-studi') }}" class="nav-link {{ Request::is('program-studi*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> Program Studi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/matakuliah') }}" class="nav-link {{ Request::is('matakuliah*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Matakuliah
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/dosen') }}" class="nav-link {{ Request::is('dosen*') ? 'active' : '' }}">
                <i class="bi bi-person-video3"></i> Dosen
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/dosen-matakuliah') }}" class="nav-link {{ Request::is('dosen-matakuliah*') ? 'active' : '' }}">
                <i class="bi bi-person-workspace"></i> Dosen Matakuliah
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/materi') }}" class="nav-link {{ Request::is('materi*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf"></i> Materi PDF
            </a>
        </li>
    </ul>
</div>
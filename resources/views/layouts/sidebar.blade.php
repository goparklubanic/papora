<ul class="nav flex-column">
  <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ url('renstra/jelajah') }}">Renstra</a>
  </li>
  <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('rensi.index') }}">Rencana Aksi</a>
  </li>
  <li class="nav-item bg-link">
    {{-- <a class="nav-link my-1 p-0" href="{{ url('edit/analisa/00-00-00-00-00-00') }}">Pengukuran Kinerja</a> --}}
    {{-- <a href="{{ url('rensi/ukur-kinerja/00-00-00-00-00-00') }}" class="nav-link my-1 p-0">Pengukuran Kinerja</a> --}}
    <a href="{{ url('rensi/sk-list') }}" class="nav-link my-1 p-0">Pengukuran Kinerja</a>
  </li>
  <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('rensi.nilai-kinerja') }}">Penilaian Kinerja</a>
  </li>
  <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ url('rensi/iku/00-00-00-00-00-00') }}">I K U</a>
  </li>
  {{-- {{ Auth::user()->name }} --}}
  @if (Auth::check() && Auth::user()->name == 'Walidata')
    <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('walidata.index') }}">Administrator</a>
  </li>
    <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('resuman.index') }}">Manajemen User</a>
  </li>
    <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('walidata.desc') }}">Data Deskripsi</a>
  </li>
    <li class="nav-item bg-link">
    <a class="nav-link my-1 p-0" href="{{ route('walidata.indikator') }}">Data Indikator</a>
  </li>
  @endif
</ul>
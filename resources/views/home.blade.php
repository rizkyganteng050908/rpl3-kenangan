<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kenang-Kenangan RPL 3 - SMK Wahidin Kota Cirebon</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{background:#07111f;color:#fff;line-height:1.5}
nav{position:sticky;top:0;z-index:100;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:14px 6%;background:#040e1bf5;border-bottom:1px solid #173a57}
.nav-logo{color:#00c6ff;font-size:22px;font-weight:bold}
.nav-menu{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.nav-menu a{color:#cfe3f3;text-decoration:none;font-size:14px}
.nav-menu a:hover{color:#fff}
.logout{padding:8px 14px;border:none;border-radius:8px;background:#e63946;color:#fff;font-weight:bold;cursor:pointer;font-size:13px}
.admin-link{padding:8px 14px;border-radius:8px;background:linear-gradient(90deg,#008cff,#743cff);color:#fff!important;font-weight:bold;font-size:13px}
.hero{min-height:460px;display:flex;justify-content:center;align-items:center;text-align:center;padding:64px 20px;background:radial-gradient(circle at 20% 20%,#075985,transparent 42%),radial-gradient(circle at 80% 70%,#4c1d95,transparent 42%),#030a14}
.hero h1{font-size:clamp(44px,10vw,86px);color:#00c6ff}
.hero h2{font-size:clamp(18px,4vw,26px);margin-top:4px}
.hero p{color:#b7c8d8;max-width:640px;margin:14px auto;font-size:15px}
section{padding:56px 6%;max-width:1160px;margin:auto}
.section-title{text-align:center;margin-bottom:28px}
.section-title h2{font-size:clamp(22px,4vw,28px)}
.section-title p{color:#91a8bd;font-size:14px;margin-top:4px}
.class-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.class-card{padding:24px;text-align:center;background:#0b2035;border:1px solid #1b4667;border-radius:16px}
.student-list{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
.student{padding:9px 14px;border-radius:10px;background:#0d2135;border:1px solid #1c415c;color:#d9e9f6;font-size:14px}
.student.clickable{cursor:pointer;border-color:#266394}
.student.clickable:hover{background:#12304d}
.album{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:14px}
.photo{aspect-ratio:1/1;border:1px solid #1c4866;border-radius:12px;overflow:hidden;cursor:pointer;background:#0b1725}
.photo img{width:100%;height:100%;object-fit:cover;transition:transform .2s}
.photo:hover img{transform:scale(1.04)}
.guest-form{max-width:560px;margin:0 auto 24px;display:grid;gap:12px}
.guest-form input,.guest-form textarea{width:100%;padding:12px;border-radius:10px;border:1px solid #214866;background:#071522;color:#fff;font-size:14px}
.guest-form button{padding:12px;border:none;border-radius:10px;background:linear-gradient(90deg,#008cff,#743cff);color:#fff;font-weight:bold;cursor:pointer;font-size:15px}
.msg{max-width:700px;margin:0 auto 12px;padding:14px;background:#0d2135;border:1px solid #1c415c;border-radius:12px;word-wrap:break-word}
.msg strong{color:#51c8ff}
.msg small{color:#7d95a9;margin-left:8px}
.lightbox{display:none;position:fixed;inset:0;background:#000000e6;z-index:999;justify-content:center;align-items:center;padding:20px}
.lightbox img{max-width:92vw;max-height:82vh;border-radius:10px}
.close-lb{position:absolute;top:20px;right:24px;padding:8px 16px;border-radius:20px;border:none;background:#e63946;color:#fff;font-weight:bold;cursor:pointer}
footer{padding:28px 16px;text-align:center;background:#030912;color:#8095a8;font-size:14px}

@media (max-width:600px){
  nav{justify-content:center;padding:12px 14px}
  .nav-menu{justify-content:center;gap:10px}
  .nav-menu a{font-size:13px}
  .hero{min-height:380px;padding:48px 16px}
  section{padding:40px 16px}
  .album{grid-template-columns:repeat(auto-fill,minmax(145px,1fr));gap:10px}
  .student{padding:8px 12px;font-size:13px}
}
</style>
</head>
<body>
  <nav>
    <div class="nav-logo">RPL.DEV</div>
    <div class="nav-menu">
      <a href="#beranda">Beranda</a>
      <a href="#kelas">Kelas</a>
      <a href="#siswa">Siswa</a>
      <a href="#album">Album</a>
      <a href="#pesan">Pesan</a>
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="admin-link">Panel Admin</a>
      @endif
      <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit" class="logout">Keluar</button>
      </form>
    </div>
  </nav>

  <header class="hero" id="beranda">
    <div>
      <p>Halo, <strong>{{ session('visitor_fullname', auth()->user()->name) }}</strong> • SMK Wahidin Kota Cirebon</p>
      <h1>RPL 3</h1>
      <h2>Satu Kelas, Sejuta Cerita</h2>
      <p>Tempat menyimpan cerita, kebersamaan, perjuangan, dan kenangan indah keluarga besar RPL 3.</p>
    </div>
  </header>

  <section id="kelas">
    <div class="section-title"><h2>Perjalanan Kelas RPL</h2></div>
    <div class="class-grid">
      <div class="class-card"><h3>Kelas X</h3><p>Wali Kelas: <strong>Bu Bella</strong></p></div>
      <div class="class-card"><h3>Kelas XI</h3><p>Wali Kelas: <strong>Bu Eka</strong></p></div>
      <div class="class-card"><h3>Kelas XII</h3><p>Wali Kelas: <strong>Pak Bayu</strong></p></div>
    </div>
  </section>

  <section id="siswa">
    <div class="section-title"><h2>Nama-Nama Siswa</h2><p>Klik nama yang berbingkai biru untuk melihat hobi</p></div>
    <h3>Laki-Laki</h3>
    <div class="student-list" id="maleList"></div>
    <h3 style="margin-top:20px">Perempuan</h3>
    <div class="student-list" id="femaleList"></div>
  </section>

  <section id="album">
    <div class="section-title"><h2>Album Kenang-Kenangan ({{ $photos->count() }})</h2><p>Foto tersimpan di server</p></div>
    <div class="album">
      @forelse($photos as $photo)
        <div class="photo" onclick="openLB('{{ url('media/' . $photo->image_path) }}')">
          <img src="{{ url('media/' . $photo->image_path) }}" alt="{{ $photo->title ?? 'Foto Kenangan' }}" loading="lazy">
        </div>
      @empty
        <p style="color:#91a8bd">Belum ada foto yang diupload oleh admin.</p>
      @endforelse
    </div>
  </section>

  <section id="pesan">
    <div class="section-title"><h2>Pesan & Kesan</h2></div>
    @if(session('success'))
      <p style="text-align:center;color:#51c8ff;margin-bottom:14px">{{ session('success') }}</p>
    @endif
    <form class="guest-form" method="POST" action="{{ route('messages.store') }}">
      @csrf
      <input name="name" type="text" maxlength="40" value="{{ session('visitor_fullname', '') }}" placeholder="Nama kamu" required>
      <textarea name="message" rows="3" maxlength="300" placeholder="Tulis pesan dan kesan..." required></textarea>
      <button type="submit">Kirim Pesan</button>
    </form>
    @forelse($messages as $m)
      <div class="msg">
        <strong>{{ $m->name }}</strong><small>{{ $m->created_at->format('d M Y') }}</small>
        <p>{{ $m->message }}</p>
      </div>
    @empty
      <p style="text-align:center;color:#91a8bd">Belum ada pesan.</p>
    @endforelse
  </section>

  <div class="lightbox" id="lightbox" onclick="this.style.display='none'">
    <button class="close-lb" type="button">Tutup</button>
    <img id="lbImg" src="" alt="Foto Kenangan">
  </div>

  <footer>© 2026 <strong>RPL 3</strong> • SMK Wahidin Kota Cirebon</footer>

  <script>
    const MALE = [
      {nama:"Alvian"},{nama:"Apis",hobi:"Menggambar"},{nama:"Cristo",hobi:"Main Game"},
      {nama:"Dafa septian wibowo"},{nama:"Darbi"},{nama:"Dika",hobi:"Pelawak"},
      {nama:"Dimas Eka Saputra"},{nama:"Fadly Irawan"},{nama:"Galih",hobi:"Bikin Velocity SM JJ"},
      {nama:"Hafid"},{nama:"Ibnu Fajar Siqid"},{nama:"Januar Nurjati"},
      {nama:"Mochamad Rizky R",hobi:"Membuat Portofolio, Website dan juga APK"},
      {nama:"Muhammad Raihan"},{nama:"Rayhan Dzaky"},{nama:"Rifky Aristio"},
      {nama:"Rizky"},{nama:"Rizky Hartapi"},{nama:"Rizky Nursaman"},
      {nama:"Satria",hobi:"Bermain Bola"},{nama:"Sharul"},{nama:"Syahrul"},{nama:"Syauqi"}
    ];
    const FEMALE = [
      {nama:"Bunga"},{nama:"Donela Natalia Salim"},{nama:"Feby"},{nama:"Jeni"},
      {nama:"Kirana"},{nama:"Latifah"},{nama:"Lusi"},{nama:"Oca"},{nama:"Septi"}
    ];
    const render = (id, list) => {
      document.getElementById(id).innerHTML = list.map(s =>
        s.hobi
          ? `<button type="button" class="student clickable" onclick="alert('${s.nama} — Hobi: ${s.hobi}')">${s.nama}</button>`
          : `<div class="student">${s.nama}</div>`
      ).join('');
    };
    render('maleList', MALE);
    render('femaleList', FEMALE);
    function openLB(src){
      document.getElementById('lbImg').src = src;
      document.getElementById('lightbox').style.display = 'flex';
    }
  </script>
</body>
</html>
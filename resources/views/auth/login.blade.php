<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Kenang-Kenangan RPL 3</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:24px 16px;background:linear-gradient(135deg,#020711,#123e63,#3d176b);color:#fff}
.login-box{width:100%;max-width:410px;padding:32px 24px;text-align:center;background:#081728;border:1px solid #168cff;border-radius:20px;box-shadow:0 10px 35px #008cff33}
.logo{width:76px;height:76px;margin:auto;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#00c6ff,#743cff);font-size:26px;font-weight:bold;object-fit:cover}
h1{margin-top:16px;font-size:26px}
p{margin:8px 0 20px;color:#9db5cc;font-size:15px}
.school-chip{display:inline-block;margin:-6px 0 20px;padding:6px 14px;border:1px solid #1c4866;border-radius:30px;background:#0d2238;color:#58c9ff;font-size:13px}
.input-box{margin-bottom:15px;text-align:left;position:relative}
.input-box label{display:block;margin-bottom:6px;font-size:14px;color:#cfe3f3}
.input-box input{width:100%;padding:12px 14px;border-radius:10px;border:1px solid #214866;background:#071522;color:#fff;font-size:15px;outline:none}
.input-box input#password{padding-right:74px}
.input-box input:focus{border-color:#168cff}
.eye{position:absolute;right:8px;bottom:7px;background:#0d2238;border:1px solid #1c4866;border-radius:7px;color:#58c9ff;font-size:12px;font-weight:bold;cursor:pointer;padding:6px 10px}
.login-btn{width:100%;padding:14px;margin-top:6px;border:none;border-radius:10px;color:#fff;font-size:15px;font-weight:bold;background:linear-gradient(90deg,#008cff,#743cff);cursor:pointer}
.login-btn:hover{opacity:.95}
.error{margin-top:14px;padding:10px 12px;border-radius:8px;background:#3b1219;border:1px solid #7f1d1d;color:#ff8a8a;font-size:14px}

@media (max-width:480px){
  .login-box{padding:26px 18px;border-radius:16px}
  .logo{width:66px;height:66px;font-size:23px}
  h1{font-size:23px}
}
</style>
</head>
<body>
  <div class="login-box">
    @if(!empty($loginLogo))
      <img src="{{ url('media/' . $loginLogo) }}" alt="Logo RPL 3" class="logo" style="background:none;">
    @else
      <div class="logo">R3</div>
    @endif

    <h1>RPL 3</h1>
    <p>Website Kenang-Kenangan</p>
    <div class="school-chip">SMK Wahidin Kota Cirebon</div>

    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="input-box">
        <label for="fullname">Nama Lengkap</label>
        <input id="fullname" name="fullname" type="text" value="{{ old('fullname') }}" placeholder="Masukkan nama lengkap kamu" required>
      </div>
      <div class="input-box">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="RPL3, admin, atau akun sekolah" required>
      </div>
      <div class="input-box">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Masukkan password" required>
        <button class="eye" type="button" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.textContent=p.type==='password'?'Lihat':'Tutup'">Lihat</button>
      </div>
      <button type="submit" class="login-btn">Masuk ke Website</button>
    </form>

    @if($errors->any())
      <div class="error">{{ $errors->first() }}</div>
    @endif
  </div>
</body>
</html>
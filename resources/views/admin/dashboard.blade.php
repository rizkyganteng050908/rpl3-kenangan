<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - RPL 3</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #0f172a; color: #f1f5f9; }
        .container { width: 100%; max-width: 1100px; margin: 0 auto; padding: 16px; }
        .topbar {
            display: flex; flex-wrap: wrap; justify-content: space-between;
            align-items: center; gap: 12px; margin-bottom: 20px;
            background: #1e293b; padding: 16px; border-radius: 12px;
        }
        .topbar h1 { margin: 0; font-size: 20px; display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
        .btn-group { display: flex; gap: 8px; flex-wrap: wrap; }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }
        .card {
            background: #1e293b; padding: 18px; border-radius: 12px;
            border: 1px solid #334155;
        }
        .card h2 { margin-top: 0; font-size: 17px; color: #38bdf8; }
        label { display: block; font-size: 13px; margin: 10px 0 4px; color: #cbd5e1; }
        input {
            width: 100%; padding: 10px 12px; border-radius: 8px;
            border: 1px solid #475569; background: #0f172a; color: #fff;
            font-size: 14px;
        }
        button, .btn {
            width: 100%; padding: 10px 14px; margin-top: 12px;
            border: none; border-radius: 8px; background: #2563eb;
            color: #fff; font-weight: 600; cursor: pointer; font-size: 14px;
            text-decoration: none; display: inline-block; text-align: center;
        }
        button:hover, .btn:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; width: auto; margin-top: 0; padding: 6px 12px; font-size: 12px; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { width: auto; margin-top: 0; padding: 8px 14px; }
        .btn-secondary { background: #475569; }
        .alert-success { background: #065f46; color: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #7f1d1d; color: #fee2e2; padding: 12px; border-radius: 8px; margin-bottom: 16px; }
        .list-item {
            display: flex; justify-content: space-between; align-items: center;
            gap: 10px; padding: 10px; background: #0f172a; border-radius: 8px;
            margin-top: 8px; font-size: 14px;
        }
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px; margin-top: 12px;
        }
        .photo-box { background: #0f172a; padding: 8px; border-radius: 8px; text-align: center; }
        .photo-box img { width: 100%; height: 110px; object-fit: cover; border-radius: 6px; }
        .photo-box p { font-size: 12px; margin: 6px 0; color: #cbd5e1; }

        /* Notifikasi Toast & Badge */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 340px;
            animation: slideIn 0.3s ease;
        }
        .toast-success { background: #065f46; color: #d1fae5; border: 1px solid #10b981; }
        .toast-error { background: #7f1d1d; color: #fee2e2; border: 1px solid #ef4444; }
        .badge-notif {
            background: #ef4444;
            color: #fff;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h1>
                Panel Admin RPL 3
                @if($unreadCount > 0)
                    <span class="badge-notif">{{ $unreadCount }} Baru</span>
                @endif
            </h1>
            <div class="btn-group">
                <a href="{{ route('home') }}" class="btn btn-sm btn-secondary">Lihat Website</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-sm btn-danger">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <!-- Atur Logo Halaman Login -->
        <div class="card" style="margin-bottom: 16px;">
            <h2>Logo Halaman Login</h2>
            <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:12px;">
                @if(!empty($loginLogo))
                    <img src="{{ url('media/' . $loginLogo) }}" alt="Logo Saat Ini" style="width:70px; height:70px; border-radius:50%; object-fit:cover; border:2px solid #38bdf8;">
                @else
                    <div style="width:70px; height:70px; border-radius:50%; display:grid; place-items:center; background:linear-gradient(135deg,#00c6ff,#743cff); font-weight:bold; font-size:22px;">R3</div>
                @endif
                <div style="font-size:13px; color:#94a3b8;">
                    Format: JPG, PNG, WEBP, SVG (maks 2MB). Disarankan gambar berbentuk persegi (1:1).
                </div>
            </div>

            <form action="{{ route('admin.logo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="logo" accept="image/*" required>
                <button type="submit">Simpan Logo Baru</button>
            </form>

            @if(!empty($loginLogo))
                <form action="{{ route('admin.logo.delete') }}" method="POST" style="margin-top:8px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger" style="width:100%; padding:10px;">Hapus Logo (Kembali ke R3)</button>
                </form>
            @endif
        </div>

        <div class="grid-2">
            <!-- Ubah Password Admin -->
            <div class="card">
                <h2>Ubah Password Admin</h2>
                <form action="{{ route('admin.password.update') }}" method="POST">
                    @csrf
                    <label>Password Lama</label>
                    <input type="password" name="current_password" required>

                    <label>Password Baru (min. 6 karakter)</label>
                    <input type="password" name="new_password" required minlength="6">

                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required minlength="6">

                    <button type="submit">Simpan Password Baru</button>
                </form>
            </div>

            <!-- Tambah Akun Login Sekolah -->
            <div class="card">
                <h2>Tambah Akun Login Sekolah</h2>
                <form action="{{ route('admin.school-accounts.store') }}" method="POST">
                    @csrf
                    <label>Label Akun (contoh: Guru RPL / Kelas Lain)</label>
                    <input type="text" name="label" required>

                    <label>Username</label>
                    <input type="text" name="username" required>

                    <label>Password (min. 4 karakter)</label>
                    <input type="password" name="password" required minlength="4">

                    <button type="submit">Tambah Akun</button>
                </form>

                <hr style="border-color:#334155; margin:16px 0;">
                <h3 style="font-size:14px; margin:0 0 8px;">Daftar Akun Sekolah</h3>
                @forelse($schoolAccounts as $acc)
                    <div class="list-item">
                        <div>
                            <strong>{{ $acc->label }}</strong><br>
                            <small style="color:#94a3b8;">Username: {{ $acc->username }}</small>
                        </div>
                        <form action="{{ route('admin.school-accounts.delete', $acc->id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p style="font-size:13px; color:#94a3b8;">Belum ada akun tambahan (default: RPL3 / RPL3).</p>
                @endforelse
            </div>
        </div>

        <div class="grid-2">
            <!-- Upload Banyak Foto -->
            <div class="card">
                <h2>Upload Foto Album</h2>
                <form action="{{ route('admin.photos.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label>Pilih Foto (Bisa pilih banyak sekaligus • JPG/PNG/WEBP, maks 4MB/foto)</label>
                    <input type="file" name="photos[]" accept="image/*" multiple required>

                    <label>Caption (opsional)</label>
                    <input type="text" name="caption" placeholder="Contoh: Foto bareng kelas">

                    <button type="submit">Upload Semua Foto</button>
                </form>

                <div class="photo-grid">
                    @foreach($photos as $photo)
                        <div class="photo-box">
                            <img src="{{ url('media/' . $photo->image_path) }}" alt="Foto">
                            <p>{{ $photo->title ?? '-' }}</p>
                            <form action="{{ route('admin.photos.delete', $photo->id) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Notifikasi Login Pengunjung -->
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <h2 style="margin:0;">Log Login ({{ $unreadCount }} baru)</h2>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        @if($unreadCount > 0)
                            <form action="{{ route('admin.notifications.read') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-sm btn-secondary">Tandai Dibaca</button>
                            </form>
                        @endif
                        @if($logs->count() > 0)
                            <form action="{{ route('admin.logs.clear') }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus semua log login?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus Semua</button>
                            </form>
                        @endif
                    </div>
                </div>
                <div style="margin-top:10px; max-height:360px; overflow-y:auto;">
                    @forelse($logs as $log)
                        <div class="list-item">
                            <div style="flex:1;">
                                <strong>{{ $log->fullname }}</strong>
                                <span style="color:#94a3b8; font-size:12px;">({{ $log->username }})</span><br>
                                <small style="color:#64748b;">{{ $log->created_at->format('d M Y, H:i') }} • {{ $log->ip_address }}</small>
                            </div>
                            <div style="display:flex; align-items:center; gap:6px;">
                                @if(!$log->is_read)
                                    <span style="background:#0284c7; padding:2px 8px; border-radius:99px; font-size:11px;">Baru</span>
                                @endif
                                <form action="{{ route('admin.logs.delete', $log->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:13px; color:#94a3b8;">Belum ada pengunjung yang login.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Daftar Pesan & Kesan -->
        <div class="card" style="margin-top: 16px;">
            <h2>Pesan & Kesan Masuk ({{ $messages->count() }})</h2>
            <div style="max-height: 420px; overflow-y: auto;">
                @forelse($messages as $m)
                    <div class="list-item" style="align-items: flex-start;">
                        <div style="flex: 1; word-break: break-word;">
                            <strong>{{ $m->name }}</strong>
                            <small style="color:#64748b; margin-left:6px;">{{ $m->created_at->format('d M Y, H:i') }}</small>
                            <p style="margin:6px 0 0; color:#e2e8f0; font-size:14px;">{{ $m->message }}</p>
                        </div>
                        <form action="{{ route('admin.messages.delete', $m->id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p style="font-size:13px; color:#94a3b8;">Belum ada pesan dan kesan yang masuk.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Toast Notifikasi Pop-up -->
    @if(session('success'))
        <div class="toast toast-success" id="toastNotif">
            <span>✅ {{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="toast toast-error" id="toastNotif">
            <span>⚠️ {{ $errors->first() }}</span>
        </div>
    @endif

    <script>
        const toast = document.getElementById('toastNotif');
        if (toast) {
            setTimeout(() => {
                toast.style.transition = 'opacity 0.4s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        }
    </script>
</body>
</html>
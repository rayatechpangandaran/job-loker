<!-- resources/views/emails/admin-usaha-approved.blade.php -->

<h2>🎉 Selamat Bergabung!</h2>

<p>Halo <strong>{{ $user->nama }}</strong>,</p>

<p>Akun usaha Anda telah <strong>berhasil diverifikasi</strong>.</p>

<p>Berikut akun login Anda:</p>

<ul>
    <li><strong>Email:</strong> {{ $user->email }}</li>
    <li><strong>Password:</strong> {{ $password }}</li>
</ul>
<strong>Password Anda tidak ada yang mengetahui oleh pihak kami karena telah di buatkan oleh sistem dan
    ternskripsi</strong>
<b>Jangan Login menggunakan google, Gunakan Login manual dengan form yang di sediakan</b>
<p>Silakan login melalui link berikut:</p>

<p>
    <a href="{{ url('/login') }}">
        {{ url('/login') }}
    </a>
</p>

<p>
    Demi keamanan, silakan segera ganti password setelah login.
</p>

<p>Salam,<br>
    <strong>Rayatechpangandaran || CV Karunia Abadi Interconnection</strong>
</p>

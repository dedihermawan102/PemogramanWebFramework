@extends('layout')

@section('content')
<div class="card p-4 text-center">
  <!-- Foto Profil -->
  <img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil" class="profile-img mx-auto">

  <!-- Nama & Data -->
  <h2>Nama Lengkap: DEDI HERMAWAN</h2>
  <p class="text-muted">NIM: 6304250089 | Prodi: Sarjana Terapan Rekayasa Perangkat Lunak 1D</p>

  <!-- Kontak -->
  <p><strong>No. Kontak:</strong> 085265717733</p>

  <!-- Media Sosial -->
  <div class="social-links">
    <a href="https://instagram.com/username" target="_blank" class="text-danger">
      <i class="bi bi-instagram"></i> Instagram
    </a>
    <a href="https://facebook.com/username" target="_blank" class="text-primary">
      <i class="bi bi-facebook"></i> Facebook
    </a>
  </div>

  <!-- Video Produk -->
  <div class="video-container mt-4">
    <video controls width="100%">
      <source src="{{ asset('videos/video-produk.mp4') }}" type="video/mp4">
      Browser Anda tidak mendukung video.
    </video>
  </div>
</div>

<footer class="text-center mt-4 text-muted">
<p>&copy; 2025 Lidi Sawit. All Rights Reserved.</p>
</footer>
@endsection

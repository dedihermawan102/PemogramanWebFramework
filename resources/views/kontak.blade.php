@extends('layout')

@section('content')
<h2>Contact Me</h2>
<form class="mt-3">
  
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" placeholder="Masukkan email Anda">
  </div>
  <div class="mb-3">
    <label class="form-label">Pesan</label>
    <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda"></textarea>
  </div>
  <button type="submit" class="btn btn-success">Kirim</button>
</form>

@endsection

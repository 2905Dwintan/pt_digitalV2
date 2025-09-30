@extends('layouts.frontend.app')

@section('title', 'Contact Us - PT. Digital')

@section('content')
<style>
/* ==== CSS yang sama seperti versi sebelumnya ==== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Arial', sans-serif;
}
body { background: #f7f7f7; color: #333; }
/* … (seluruh CSS tetap) … */
</style>

<!-- Contact Section -->
<section id="contact" class="contact-section">
  <h2>Contact</h2>
  <div class="contact-container">

    <!-- Contact Info -->
    <div class="contact-info">
      <div class="box">
        <i class="icon">📍</i>
        <h3>Address</h3>
        <p>LANGENSARI<br>KOTA BANJAR</p>
      </div>
      <div class="box">
        <i class="icon">📞</i>
        <h3>Call Us</h3>
        <p>088665078549<br>081939589398</p>
      </div>
      <div class="box">
        <i class="icon">📧</i>
        <h3>Email Us</h3>
        <p>
          <a href="mailto:PT.Digital@gmail.com">PT.Digital@gmail.com</a><br>
          <a href="mailto:ptdigitalbanjar@gmail.com">ptdigitalbanjar@gmail.com</a>
        </p>
      </div>
      <div class="box">
        <i class="icon">⏰</i>
        <h3>Open Hours</h3>
        <p>Monday - Friday<br>9:00AM - 20:00PM</p>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-form">
      {{-- ALERT sukses --}}
      @if(session('success'))
        <div class="alert alert-success mb-3">
          {{ session('success') }}
        </div>
      @endif

      {{-- FORM konek ke backend --}}
      <form action="{{ route('contact.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <input type="text" name="name" placeholder="NAMA" required>
          <input type="email" name="email" placeholder="EMAIL" required>
        </div>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Description" rows="5" required></textarea>
        <button type="submit" class="btn-submit">Send Message</button>
      </form>
    </div>

  </div>
</section>

<!-- Info Section -->
<section class="info-section">
  <div class="info-container">
    <div class="info-logo">
      <h3>PT. DIGITAL</h3>
      <p>
        “PT Digital hadir untuk menciptakan solusi teknologi yang inovatif,
        efisien, dan berdampak nyata bagi perkembangan bisnis di era digital.”
      </p>
    </div>
    <div class="info-social">
      <h4>Media Sosial</h4>
      <ul>
        <li><img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
            <a href="#">08778282111</a></li>
        <li><img src="https://img.icons8.com/color/48/facebook.png" alt="Facebook">
            <a href="#">PT_Digitalbanjar</a></li>
        <li><img src="https://img.icons8.com/color/48/twitter--v1.png" alt="Twitter">
            <a href="#">PT.Digital_Banjar</a></li>
        <li><img src="https://img.icons8.com/color/48/instagram-new.png" alt="Instagram">
            <a href="#">PT.DIGITAL_Banjar</a></li>
      </ul>
    </div>
    <div class="info-nav">
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Sejarah</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <p>&copy; 2025 PT. Digital. All Rights Reserved.</p>
  <p>Made with ❤️ in Banjar | <a href="#">Privacy Policy</a></p>
</footer>
@endsection

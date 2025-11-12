<!-- resources/views/components/about.blade.php -->
@extends('navbar')

@section('content')
{{-- use your main layout --}}

@section('content')
<section class="bg-gray-50 py-12">
  <div class="max-w-5xl mx-auto px-6">

    <!-- Header -->
    <div class="text-center mb-10">
      <h1 class="text-4xl font-bold mb-3">About Us</h1>
      <p class="text-gray-600 max-w-2xl mx-auto">
        Welcome to our blog — a place where ideas, stories, and inspiration come together.  
        We write to share knowledge, explore creativity, and connect with people like you.
      </p>
    </div>

    <!-- Hero Image + Intro -->
    <div class="flex flex-col md:flex-row items-center gap-8 bg-white p-8 rounded-2xl shadow-md mb-12">
      <img src="{{ asset('storage/uploads/author.jpg') }}" alt="Author" class="w-64 h-64 object-cover rounded-xl shadow">
      <div>
        <h2 class="text-2xl font-semibold mb-2">Our Story</h2>
        <p class="text-gray-700 leading-relaxed">
          This blog started as a small idea — a way to document thoughts and experiences — and quickly grew into a
          space where we share lifestyle tips, technology insights, and everyday learnings.  
          We believe in keeping things <strong>simple, practical, and meaningful</strong>, so every reader leaves with something useful.
        </p>
        <p class="mt-3 text-gray-700">
          Over time, this blog has become a community-driven platform, not just about writing but also about connecting with readers.
        </p>
      </div>
    </div>

    <!-- Mission Section -->
    <div class="mb-12">
      <h2 class="text-3xl font-semibold mb-4">Our Mission</h2>
      <p class="text-gray-700 leading-relaxed">
        Our mission is to create content that inspires, informs, and adds value to everyday life.  
        Whether it’s through sharing productivity hacks, exploring technology, or simply telling relatable stories,  
        our goal is to bring readers closer to ideas that matter.
      </p>
    </div>

    <!-- Values Section -->
    <div class="grid md:grid-cols-3 gap-6 mb-12">
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">✨ Simplicity</h3>
        <p class="text-gray-600">We believe the best ideas are simple, clear, and easy to apply in daily life.</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">💡 Creativity</h3>
        <p class="text-gray-600">Our content is inspired by curiosity, imagination, and exploring new perspectives.</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">🤝 Community</h3>
        <p class="text-gray-600">This blog is for everyone — a place to share, learn, and grow together.</p>
      </div>
    </div>

    <!-- Closing -->
    <div class="text-center">
      <h2 class="text-2xl font-bold mb-2">Thank You for Being Here 💖</h2>
      <p class="text-gray-700 max-w-2xl mx-auto">
        Your support and curiosity keep this blog alive.  
        We’re excited to continue this journey with you, one story at a time.
      </p>
    </div>

  </div>
</section>
@endsection

@endsection
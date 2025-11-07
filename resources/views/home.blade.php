@extends('layouts')

@section('title', 'Home | TechPartsHub')

@section('content')

<!-- Hero Section with Background and Products -->
<section
  class="text-white py-5"
  style="background: url('https://img.freepik.com/premium-photo/headphones-laptop-computer-black-desktop-listening-music-audio-sound-concept_90380-4311.jpg') no-repeat center center; background-size: cover; min-height: 100vh;"
>
  <div class="text-center">
    <h1 class="display-4 fw-bold">Welcome to TechPartsHub</h1>
    <p class="lead">Your trusted source for high-quality computer components and accessories.</p>

    <!-- Search Form -->
    <form action="{{ route('product.view') }}" method="GET" class="d-flex justify-content-center mt-4" style="max-width: 500px; margin: auto;">
      <input
        class="form-control me-2"
        type="search"
        name="search"
        placeholder="Search products..."
        value="{{ request('search') }}"
      >
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
  </div>

  <!-- Product Listing -->
  <div class="mt-4">
    <h2 class="mb-3 text-center text-light">
      @if(!empty($query))
        Search Results for: "{{ $query }}"
      @else
        Available Products
      @endif
    </h2>

    <div class="d-flex flex-wrap justify-content-center gap-3">
      @forelse($products as $product)
        <div class="card shadow-sm" style="width: 18rem; background-color: #ffffffcc;">
          <img
            src="{{ asset('storage/' . $product->picture_id) }}"
            alt="{{ $product->name }}"
            class="card-img-top img-fluid"
            style="height: 150px; object-fit: contain; border-radius: 8px; background-color: #f8f9fa;"
            onerror="this.src='https://via.placeholder.com/150x150?text=No+Image';"
          />
          <div class="card-body text-center">
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text">Category: {{ $product->cat }}</p>
            <p class="fw-bold text-primary">₱{{ number_format($product->price, 2) }}</p>
          </div>
        </div>
      @empty
        <p class="text-center text-muted">No products found.</p>
      @endforelse
    </div>
  </div>
</section>

@endsection

@extends('layouts.home')

@section('title', 'Layanan Lainnya | BPMSPH')

@section('content')

<div class="layanan-page portal-services-page">

    <div class="page-header">
        <span class="home-eyebrow">PORTAL LAYANAN</span>
        <h1>Layanan BPMSPH</h1>
        <p>Akses layanan publik BPMSPH dan kanal layanan resmi yang tersedia.</p>
    </div>

    
<div class="services-grid">

    @foreach($services as $service)

        @php
            $imageUrl = null;

            if ($service->image) {
                $imageUrl = str_starts_with($service->image, 'img/')
                    ? asset($service->image)
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($service->image);
            }
        @endphp

        @if($service->link)
            <a href="{{ $service->link }}"
               target="_blank"
               rel="noopener noreferrer"
               class="service-card">
        @else
            <div class="service-card">
        @endif

            <div class="service-image">
                @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $service->name }}">
                @endif
            </div>

            <div class="service-info">
                <h4>{{ $service->name }}</h4>
                <p>{{ $service->subtitle }}</p>
            </div>

        @if($service->link)
            </a>
        @else
            </div>
        @endif

        @endforeach

</div>

</div>

@endsection
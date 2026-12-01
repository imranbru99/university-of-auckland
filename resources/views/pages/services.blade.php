@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aucklandwell offers Pacific Skills Diagnostic, Data Methods Coaching, Archive Review Block, Innovation Lab Studio, Island Scholar Cohort, and Mentor Progress Review across Auckland, North Shore, Manukau, Waitakere & Greater Auckland.</p>
        <div class="grid-3">
            @foreach([
                ['pacific-skills-diagnostic','Pacific Skills Diagnostic','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['data-methods-coaching','Data Methods Coaching','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['archive-review-block','Archive Review Block','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['innovation-lab-studio','Innovation Lab Studio','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['island-scholar-cohort','Island Scholar Cohort','https://images.unsplash.com/photo-1516321490635-4b56d5ebf1c5?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

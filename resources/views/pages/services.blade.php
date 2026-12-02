@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prspan offers Media Relations Diagnostic, Reach & Impact Coaching, Press Release Block, Randolph St Communications Lab, PR Strategist Cohort, and Communications Lead Progress Review across Chicago, Loop, River North, Lincoln Park & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['media-relations-diagnostic','Media Relations Diagnostic','https://images.unsplash.com/photo-1557804506-669a693e3b2b?auto=format&fit=crop&w=1600&q=80'],
                ['reach-impact-coaching','Reach & Impact Coaching','https://images.unsplash.com/photo-1542744173-05336fcc7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['press-release-block','Press Release Block','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['randolph-st-communications-lab','Randolph St Communications Lab','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['pr-strategist-cohort','PR Strategist Cohort','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['communications-lead-progress-review','Communications Lead Progress Review','https://images.unsplash.com/photo-1560472354-b33ff0c44a43?auto=format&fit=crop&w=1600&q=80'],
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

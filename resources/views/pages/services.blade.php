@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Filmstudwell offers Filmcraft Skills Diagnostic, Production Budget Coaching, Screenwriting Literacy Block, Washington Blvd Edit Lab, Film Studies Fellow Cohort, and Program Chair Progress Review across Culver City, West LA, Marina del Rey, Playa Vista & Westside LA.</p>
        <div class="grid-3">
            @foreach([
                ['filmcraft-skills-diagnostic','Filmcraft Skills Diagnostic','https://images.unsplash.com/photo-1485846234558-83cc4cc9a6e4?auto=format&fit=crop&w=1600&q=80'],
                ['production-budget-coaching','Production Budget Coaching','https://images.unsplash.com/photo-1478729623676-97d613a79dcc?auto=format&fit=crop&w=1600&q=80'],
                ['screenwriting-literacy-block','Screenwriting Literacy Block','https://images.unsplash.com/photo-1517604931352-318939fa2750?auto=format&fit=crop&w=1600&q=80'],
                ['washington-blvd-edit-lab','Washington Blvd Edit Lab','https://images.unsplash.com/photo-1518676590721-9acf5c5cd7c0?auto=format&fit=crop&w=1600&q=80'],
                ['film-studies-fellow-cohort','Film Studies Fellow Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['program-chair-progress-review','Program Chair Progress Review','https://images.unsplash.com/photo-1574717196671-2d075d3f961f?auto=format&fit=crop&w=1600&q=80'],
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

@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lalitforge offers Studio Skills Diagnostic, Visual Methods Coaching, Exhibition Review Block, Copernicus Lab Studio, Graduate Visual Arts Cohort, and Curator Progress Review across New Delhi, Copernicus Marg, India Gate, NCR & Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['studio-skills-diagnostic','Studio Skills Diagnostic','https://images.unsplash.com/photo-1460665e7080-6e52e81b53f1?auto=format&fit=crop&w=1600&q=80'],
                ['visual-methods-coaching','Visual Methods Coaching','https://images.unsplash.com/photo-1579762599550-15b009d8c9b4?auto=format&fit=crop&w=1600&q=80'],
                ['exhibition-review-block','Exhibition Review Block','https://images.unsplash.com/photo-1516280448087-6c9a9242ba5f?auto=format&fit=crop&w=1600&q=80'],
                ['copernicus-lab-studio','Copernicus Lab Studio','https://images.unsplash.com/photo-1540037874-d8cb065977b8?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-visual-arts-cohort','Graduate Visual Arts Cohort','https://images.unsplash.com/photo-1516450360451-1bf255146e2b?auto=format&fit=crop&w=1600&q=80'],
                ['curator-progress-review','Curator Progress Review','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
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

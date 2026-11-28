@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northlane Talent runs contingent search, retained search, RPO pods, executive search, interview coaching, and offer negotiation support across Chicago and remote Midwest roles.</p>
        <div class="grid-3">
            @foreach([
                ['contingent-search','Contingent Search','https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1600&q=80'],
                ['retained-search','Retained Search','https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80'],
                ['rpo-pod','RPO Pod','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
                ['executive-search','Executive Search','https://images.unsplash.com/photo-1573497019940-1cfe4d6ab2d0?auto=format&fit=crop&w=1600&q=80'],
                ['interview-coaching','Interview Coaching','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['offer-support','Offer Support','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1600&q=80'],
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

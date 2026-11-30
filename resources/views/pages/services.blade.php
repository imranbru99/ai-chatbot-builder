@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brass Ai Stack centers on AI Chatbot Builder: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-chatbot-builder-workspace','AI Chatbot Builder Workspace','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80'],
                ['ai-chatbot-builder-batch','Batch Queue','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80'],
                ['ai-chatbot-builder-presets','Presets Library','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80'],
                ['ai-chatbot-builder-export','Export Center','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['ai-chatbot-builder-analytics','Usage Analytics','https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1400&q=80'],
                ['ai-chatbot-builder-support','Guided Support','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1400&q=80'],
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

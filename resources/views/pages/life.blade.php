@extends('layouts.app')

@section('title', 'Life at PRB | '.setting('site_name'))
@section('meta_description', 'Moments from inside PRB Holdings — team meetings, office celebrations and get-togethers that shape our culture.')

@section('content')
    <x-page-hero
        eyebrow="Life at PRB"
        title="The people and moments behind every address."
        subtitle="A look inside our office — the meetings, celebrations and get-togethers that bring the PRB Holdings team together."
    />

    <section class="bg-cream py-16 lg:py-20">
        <div class="container-x">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-ink-500">
                    <span class="font-extrabold text-ink-900">{{ $images->count() }}</span> moments
                </p>
            </div>

            @if ($images->isEmpty())
                <div class="mt-10 rounded-4xl border border-dashed border-ink-900/15 bg-white px-6 py-20 text-center">
                    <span class="mx-auto grid size-16 place-items-center rounded-full bg-cream text-brand-700">
                        <x-icon name="image" class="size-7" />
                    </span>
                    <h2 class="mt-5 font-display text-2xl text-ink-900">No photos yet</h2>
                    <p class="mt-2 text-sm text-ink-500">Team moments will be added here soon.</p>
                    <a href="{{ route('about') }}" class="btn-primary mt-6">Back to About</a>
                </div>
            @else
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($images as $image)
                        <button
                            type="button"
                            data-lightbox="{{ $image->image_url }}"
                            data-lightbox-alt="Life at PRB Holdings — moment {{ $loop->iteration }}"
                            class="group relative flex aspect-4/3 items-center justify-center overflow-hidden rounded-[1.75rem] bg-ink-900"
                            data-reveal="zoom"
                            style="transition-delay: {{ ($loop->index % 3) * 60 }}ms"
                        >
                            <img src="{{ $image->image_url }}" alt="Life at PRB Holdings — moment {{ $loop->iteration }}" loading="lazy"
                                class="h-full w-full object-cover object-center transition duration-700 group-hover:scale-105">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cta-background relative overflow-hidden bg-brand-800 py-16 text-white lg:py-20" style="background-image: url('{{ asset('uploads/office/prb-2.jpeg') }}')">
        <div class="pattern-grid pointer-events-none absolute inset-0 opacity-30"></div>
        <div class="container-x relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-gold-300">Join the Team</p>
                <h2 class="mt-3 font-display text-3xl font-medium sm:text-4xl">Build your career with PRB.</h2>
                <p class="mt-3 max-w-xl text-sm text-white/55">We invest in the people behind our addresses. Get in touch to explore opportunities.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-accent btn-shine shrink-0">Contact Us <x-icon name="arrow-up-right" class="size-4" /></a>
        </div>
    </section>
@endsection

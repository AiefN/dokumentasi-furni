@extends('layouts.app')

@section('content')
    @include('sections.hero')

    <section class="intro-section" aria-labelledby="intro-title">
        <div class="container intro-grid">
            <p class="eyebrow">/ About this page</p>
            <div>
                <h2 id="intro-title">Kenali fitur utama toko.</h2>
                <p class="intro-copy">Lihat ringkasan fitur pelanggan dan admin, hasil pengujian produk, serta cara kerja notifikasi email.</p>
            </div>
        </div>
    </section>

    @include('sections.roles')
    @include('sections.documentation')
    @include('sections.documentation-list', ['categories' => $documentationCategories])
    @include('sections.permissions')
@endsection

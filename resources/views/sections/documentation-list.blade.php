<section class="documentation-list-section" id="documentation-list" aria-labelledby="documentation-list-title">
    <div class="container">
        <div class="documentation-list-intro">
            <div>
                <p class="eyebrow">Panduan dan spesifikasi</p>
                <h2 id="documentation-list-title">Dokumentasi Furni</h2>
            </div>
            <p>Daftar fitur dikelompokkan per area, dilengkapi alur, hak akses, batasan, dan hasil pengujian.</p>
        </div>

        <nav class="documentation-category-nav" aria-label="Kategori dokumentasi">
            @foreach ($categories as $category)
                <a href="#{{ $category['id'] }}">{{ $category['title'] }} <span aria-hidden="true">↓</span></a>
            @endforeach
        </nav>

        <div class="documentation-categories">
            @foreach ($categories as $category)
                <x-documentation-table :category="$category" />
            @endforeach
        </div>
    </div>
</section>

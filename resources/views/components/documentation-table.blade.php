@props(['category'])

<article class="documentation-category motion-reveal" id="{{ $category['id'] }}" aria-labelledby="{{ $category['id'] }}-title">
    <div class="documentation-category-heading">
        <div>
            <p class="eyebrow">{{ $category['label'] }}</p>
            <h3 id="{{ $category['id'] }}-title">{{ $category['title'] }}</h3>
        </div>
        <p>{{ $category['description'] }}</p>
    </div>

    <div class="documentation-items">
        @foreach ($category['items'] as $item)
            <article class="documentation-item motion-stagger">
                <div>
                    <h4>{{ $item['title'] }}</h4>
                    <p>{{ $item['description'] }}</p>
                </div>
                <span class="documentation-status documentation-status-{{ strtolower(str_replace(' ', '-', $item['status'])) }}">
                    {{ $item['status'] }}
                </span>
            </article>
        @endforeach
    </div>
</article>

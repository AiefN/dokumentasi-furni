@props(['category'])

@php
    $featureCount = collect($category['groups'])->sum(function ($group) {
        return count($group['items']);
    });
    $featureNumber = 0;
@endphp

<article class="documentation-category" id="{{ $category['id'] }}" aria-labelledby="{{ $category['id'] }}-title">
    <div class="documentation-category-heading">
        <div>
            <p class="eyebrow">{{ $category['label'] }} {{ $category['doc_code'] }}</p>
            <h3 id="{{ $category['id'] }}-title">{{ $category['title'] }}</h3>
        </div>
        <div class="documentation-category-summary">
            <p>{{ $category['description'] }}</p>
            <span class="documentation-feature-count">{{ $featureCount }} fitur</span>
        </div>
    </div>

    <div class="documentation-groups">
        @foreach ($category['groups'] as $groupIndex => $group)
            <section class="documentation-group" aria-labelledby="{{ $category['id'] }}-group-{{ $groupIndex }}">
                <h4 id="{{ $category['id'] }}-group-{{ $groupIndex }}">
                    <span class="documentation-group-number">{{ sprintf('%02d', $groupIndex + 1) }}</span>
                    {{ $group['title'] }}
                </h4>
                <div class="documentation-group-items">
                    @foreach ($group['items'] as $item)
                        @php($featureNumber++)
                        <article class="documentation-feature motion-stagger">
                            <span class="documentation-feature-number">{{ sprintf('%02d', $featureNumber) }}</span>
                            <div class="documentation-feature-content">
                                <h5>{{ $item['title'] }}</h5>
                                <p>{{ $item['description'] }}</p>
                                <div class="documentation-feature-meta">
                                    @if (!empty($item['access']))
                                        <span class="documentation-access">Akses: {{ $item['access'] }}</span>
                                    @endif
                                    <span class="documentation-status documentation-status-{{ strtolower(str_replace(' ', '-', $item['status'])) }}">
                                        {{ $item['status'] }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</article>

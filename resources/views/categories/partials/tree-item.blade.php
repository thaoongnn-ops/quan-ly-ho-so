<div class="category-node">
    <div class="category-row" style="padding-left: {{ 20 + ($level * 28) }}px;">
        <div class="category-info">
            @if ($category->children->isNotEmpty())
                <button type="button" class="category-toggle">▼</button>
            @else
                <button type="button" class="category-toggle" disabled>•</button>
            @endif

            <span class="category-name {{ $level === 0 ? 'root' : '' }}">
                {{ $category->category_code }}. {{ $category->category_name }}
            </span>

            <span class="category-count">
                ({{ $category->documents_count ?? 0 }} tài liệu)
            </span>
        </div>

    </div>

    @if ($category->children->isNotEmpty())
        <div class="category-children">
            @foreach ($category->children as $child)
                @include('categories.partials.tree-item', [
                    'category' => $child,
                    'level' => $level + 1
                ])
            @endforeach
        </div>
    @endif
</div>
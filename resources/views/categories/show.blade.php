@extends("layouts.app")
@section("title", $category->name)
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h2 class="mb-0">Категорія: {{ $category->name }}</h2>
        <a href="{{ route("categories.index") }}" class="btn btn-outline-secondary btn-sm">Назад</a>
    </div>
    <div class="card-body">
        <p><strong>Slug:</strong> <code>{{ $category->slug }}</code></p>
        <p><strong>Опис:</strong> {{ $category->description ?? "Опис відсутній" }}</p>
        <h5 class="mt-4">Товари цієї категорії (1:M):</h5>
        <ul class="list-group">
            @forelse ($category->products as $product)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="{{ route("catalog.show", $product->id) }}">{{ $product->name }}</a>
                    <span>{{ number_format((float) $product->price, 2) }} грн</span>
                </li>
            @empty
                <li class="list-group-item text-muted">У цій категорії ще немає товарів.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
@extends("layouts.app")
@section("title", $item->name)
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h2 class="mb-0">Деталі товару #{{ $item->id }}</h2>
        <a href="{{ route("catalog.index") }}" class="btn btn-outline-secondary btn-sm">Назад до списку</a>
    </div>
    <div class="card-body">
        <p><strong>Назва:</strong> {{ $item->name }}</p>
        <p><strong>Артикул (SKU):</strong> <code>{{ $item->sku }}</code></p>
        <p><strong>Категорія (1:M):</strong> {{ $item->category->name ?? "Без категорії" }}</p>
        <p><strong>Ціна:</strong> {{ number_format((float) $item->price, 2) }} грн</p>
        <p><strong>Залишок на складі:</strong> {{ $item->stock_quantity }} шт.</p>
        <p><strong>Теги (M:M):</strong>
            @forelse ($item->tags as $tag)
                <span class="badge bg-primary">{{ $tag->name }}</span>
            @empty
                <span class="text-muted">Теги відсутні</span>
            @endforelse
        </p>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route("catalog.edit", $item->id) }}" class="btn btn-warning">Редагувати</a>
        <form action="{{ route("catalog.destroy", $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm(\"Дійсно видалити товар?\");">
            @csrf @method("DELETE")
            <button type="submit" class="btn btn-danger">Видалити</button>
        </form>
    </div>
</div>
@endsection
@extends("layouts.app")
@section("title", "Каталог товарів")
@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Каталог товарів</h1>
    @auth
        <a href="{{ route("catalog.create") }}" class="btn btn-primary">Додати новий запис</a>
    @endauth
</div>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr><th>ID</th><th>Назва</th><th>Артикул (SKU)</th><th>Категорія</th><th>Теги</th><th>Ціна</th><th>Дії</th></tr>
    </thead>
    <tbody>
        @forelse ($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td><code>{{ $item->sku }}</code></td>
                <td>{{ $item->category->name ?? "Немає" }}</td>
                <td>
                    @forelse ($item->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                    @empty
                        <span class="text-muted small">—</span>
                    @endforelse
                </td>
                <td>{{ number_format((float) $item->price, 2) }} грн</td>
                <td>
                    <a href="{{ route("catalog.show", $item->id) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                    @can("update", $item)
                        <a href="{{ route("catalog.edit", $item->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                    @endcan
                    @can("delete", $item)
                        <form action="{{ route("catalog.destroy", $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm(\"Дійсно видалити товар?\");">
                            @csrf @method("DELETE")
                            <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Записів не знайдено.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $items->links("pagination::bootstrap-5") }}
@endsection
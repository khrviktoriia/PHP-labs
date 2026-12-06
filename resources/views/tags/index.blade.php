@extends("layouts.app")
@section("title", "Теги товарів")
@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Теги / Маркери</h1>
    <a href="{{ route("tags.create") }}" class="btn btn-primary">Додати тег</a>
</div>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark"><tr><th>ID</th><th>Назва</th><th>Slug</th><th>Товарів із тегом</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($tags as $tag)
            <tr>
                <td>{{ $tag->id }}</td>
                <td><span class="badge bg-secondary">{{ $tag->name }}</span></td>
                <td><code>{{ $tag->slug }}</code></td>
                <td>{{ $tag->products_count }}</td>
                <td>
                    <a href="{{ route("tags.edit", $tag->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                    <form action="{{ route("tags.destroy", $tag->id) }}" method="POST" class="d-inline" onsubmit="return confirm(\"Видалити тег?\");">
                        @csrf @method("DELETE")
                        <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Тегів не знайдено.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $tags->links() }}
@endsection
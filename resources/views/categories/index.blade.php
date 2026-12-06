@extends("layouts.app")
@section("title", "Категорії товарів")
@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Категорії товарів</h1>
    <a href="{{ route("categories.create") }}" class="btn btn-primary">Додати категорію</a>
</div>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark"><tr><th>ID</th><th>Назва</th><th>Slug</th><th>Кількість товарів</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td><code>{{ $category->slug }}</code></td>
                <td><span class="badge bg-info text-dark">{{ $category->products_count }}</span></td>
                <td>
                    <a href="{{ route("categories.show", $category->id) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                    <a href="{{ route("categories.edit", $category->id) }}" class="btn btn-sm btn-warning">Редаг.</a>
                    <form action="{{ route("categories.destroy", $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm(\"Видалити категорію?\");">
                        @csrf @method("DELETE")
                        <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Категорій не знайдено.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $categories->links() }}
@endsection
@extends("layouts.app")
@section("title", "Редагувати товар")
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white"><h2>Редагування товару #{{ $catalog->id }}</h2></div>
    <div class="card-body">
        @if ($errors->any()) <div class="alert alert-danger">Виправте помилки у формі нижче.</div> @endif
        <form action="{{ route("catalog.update", $catalog->id) }}" method="POST">
            @csrf @method("PUT")
            <x-form.input name="name" label="Назва товару" :value="$catalog->name" required />
            <x-form.input name="sku" label="Артикул / SKU" :value="$catalog->sku" required />
            <x-form.input name="price" label="Ціна (грн)" type="number" step="0.01" :value="$catalog->price" required />
            <x-form.input name="stock_quantity" label="Кількість на складі" type="number" :value="$catalog->stock_quantity" />
            <div class="mb-3">
                <label for="category_id" class="form-label">Категорія</label>
                <select name="category_id" id="category_id" class="form-select @error("category_id") is-invalid @enderror">
                    <option value="">-- Оберіть категорію --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old("category_id", $catalog->category_id) == $category->id ? "selected" : "" }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error("category_id") <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Теги / Маркери</label>
                @foreach ($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]" id="tag_{{ $tag->id }}" value="{{ $tag->id }}" {{ in_array($tag->id, old("tags", $catalog->tags->pluck("id")->toArray())) ? "checked" : "" }}>
                        <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary mt-3">Оновити</button>
            <a href="{{ route("catalog.index") }}" class="btn btn-secondary mt-3">Скасувати</a>
        </form>
    </div>
</div>
@endsection
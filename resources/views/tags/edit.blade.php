@extends("layouts.app")
@section("title", "Редагувати тег")
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white"><h2>Редагування тегу #{{ $tag->id }}</h2></div>
    <div class="card-body">
        <form action="{{ route("tags.update", $tag->id) }}" method="POST">
            @csrf @method("PUT")
            <x-form.input name="name" label="Назва тегу" :value="$tag->name" required />
            <button type="submit" class="btn btn-primary">Оновити</button>
            <a href="{{ route("tags.index") }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection
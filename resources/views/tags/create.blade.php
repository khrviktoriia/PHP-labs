@extends("layouts.app")
@section("title", "Додати тег")
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white"><h2>Новий тег</h2></div>
    <div class="card-body">
        <form action="{{ route("tags.store") }}" method="POST">
            @csrf
            <x-form.input name="name" label="Назва тегу" required />
            <button type="submit" class="btn btn-success">Зберегти</button>
            <a href="{{ route("tags.index") }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection
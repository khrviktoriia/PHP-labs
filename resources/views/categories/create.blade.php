@extends("layouts.app")
@section("title", "Додати категорію")
@section("content")
<div class="card shadow-sm">
    <div class="card-header bg-white"><h2>Нова категорія</h2></div>
    <div class="card-body">
        <form action="{{ route("categories.store") }}" method="POST">
            @csrf
            <x-form.input name="name" label="Назва категорії" required />
            <x-form.input name="description" label="Опис категорії" />
            <button type="submit" class="btn btn-success">Зберегти</button>
            <a href="{{ route("categories.index") }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection
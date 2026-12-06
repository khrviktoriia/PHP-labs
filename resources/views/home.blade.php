@extends('layouts.app')

@section('title', 'Головна сторінка — Інтернет-магазин')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
    <h1 class="display-5 fw-bold">Система управління інтернет-магазином</h1>
    <p class="col-md-8 fs-4">Лабораторна робота № 7 з вивчення шаблонізатора Blade, компонентів форм та реляційних CRUD-інтерфейсів.</p>
    <div class="d-flex gap-2">
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg">Перейти до товарів</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">Категорії</a>
        <a href="{{ route('tags.index') }}" class="btn btn-outline-secondary btn-lg">Теги</a>
    </div>
</div>
@endsection

@extends('layouts.layout')

@section('content')

<div class="container py-5">

    <!-- Message de bienvenue -->
    <div class="mb-4">
        <h2 class="fw-bold text-dark">👋 Bonjour, {{ Auth::user()->name }}</h2>
        <p class="text-muted">Bienvenue sur votre tableau de bord</p>
    </div>

    <!-- Cartes statistiques -->
    <div class="row g-4">

        <!-- Articles -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-journal-richtext text-primary fs-2"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-1">Articles</h5>
                        <h3 class="text-primary mb-0">{{ $articlesCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divisions -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-diagram-3-fill text-success fs-2"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-1">Divisions</h5>
                        <h3 class="text-success mb-0">{{ $divisionsCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Catégories -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-tags-fill text-danger fs-2"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-1">Catégories</h5>
                        <h3 class="text-danger mb-0">{{ $categoriesCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection


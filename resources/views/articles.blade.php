@extends('layouts.layout')

@section('title', 'Articles')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Catalogue des articles</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- FORMULAIRE D'AJOUT --}}
    <div class="card mb-4 shadow">
        <div class="card-header custom-header">Ajouter une désignation</div>

        <div class="card-body">
            <form method="POST" action="{{ url('/articles') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Nom :</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Quantité :</label>
                        <input type="number" name="quantite" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Catégorie :</label>
                        <select name="categorie_id" class="form-select" required>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Unité :</label>
                        <select name="unite_id" class="form-select" required>
                            @foreach ($unites as $unite)
                                <option value="{{ $unite->id }}">{{ $unite->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" title="Ajouter">
                    <i class="fas fa-plus"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- TABLEAU DES ARTICLES --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Unité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($articles as $article)
            <tr>
                <td>{{ $article->nom }}</td>
                <td>{{ $article->quantite }}</td>
                <td>{{ $article->categorie->nom ?? 'N/A' }}</td>
                <td>{{ $article->unite->nom ?? 'N/A' }}</td>
                <td>
                    {{-- Modifier (icône avec modal) --}}
                    <a href="#" data-bs-toggle="modal" data-bs-target="#editModal{{ $article->id }}" class="btn btn-sm btn-outline-primary me-1">
                        <i class="fas fa-edit"></i>
                    </a>

                    {{-- Supprimer (icône avec modal) --}}
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $article->id }}">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
    
            {{-- MODAL MODIFIER --}}
            <div class="modal fade" id="editModal{{ $article->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="{{ url('/articles/' . $article->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Modifier Article</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Nom :</label>
                                    <input type="text" name="nom" class="form-control" value="{{ $article->nom }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>Quantité :</label>
                                    <input type="number" name="quantite" class="form-control" value="{{ $article->quantite }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>Catégorie :</label>
                                    <select name="categorie_id" class="form-select" required>
                                        @foreach ($categories as $categorie)
                                            <option value="{{ $categorie->id }}" {{ $categorie->id == $article->categorie_id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Unité :</label>
                                    <select name="unite_id" class="form-select" required>
                                        @foreach ($unites as $unite)
                                            <option value="{{ $unite->id }}" {{ $unite->id == $article->unite_id ? 'selected' : '' }}>{{ $unite->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- MODAL SUPPRIMER --}}
            <div class="modal fade" id="deleteModal{{ $article->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer cet article ?</p>
                            <p><strong>Nom:</strong> {{ $article->nom }}</p>
                            <p><strong>Quantité:</strong> {{ $article->quantite }}</p>
                        </div>
                        <div class="modal-footer">
                            <form method="POST" action="{{ url('/articles/' . $article->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        </tbody>
    </table>
</div>
@endsection

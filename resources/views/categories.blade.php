@extends('layouts.layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Catégories</h1>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Formulaire d'ajout --}}
    <div class="card mb-4 shadow">
        <div class="card-header custom-header">Ajouter catégorie</div>

        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-10">
                    <input type="text" name="nom" class="form-control" placeholder="Nom de la catégorie" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary" title="Ajouter">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau des catégories --}}
    <div class="card shadow">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th class="text-center" style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $categorie)
                    <tr>
                        <td>{{ $categorie->nom }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary me-1"
                                    onclick="openEditModal({{ $categorie->id }}, '{{ $categorie->nom }}')">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="openDeleteModal({{ $categorie->id }}, '{{ $categorie->nom }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach

                    @if($categories->isEmpty())
                    <tr>
                        <td colspan="2" class="text-center text-muted">Aucune catégorie disponible.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal de modification --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editModalLabel">Modifier la catégorie</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editNom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="editNom" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal de confirmation de suppression --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer la catégorie "<span id="deleteCategoryName"></span>" ? Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script de gestion des modals --}}
<script>
    function openEditModal(id, nom) {
        const form = document.getElementById('editForm');
        form.action = '/categories/' + id;
        document.getElementById('editNom').value = nom;
        const modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
    }

    function openDeleteModal(id, nom) {
        const form = document.getElementById('deleteForm');
        form.action = '/categories/' + id;
        document.getElementById('deleteCategoryName').textContent = nom;
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endsection
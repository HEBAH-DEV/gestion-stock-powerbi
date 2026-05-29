@extends('layouts.layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Fournisseur</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Formulaire d'ajout -->
    <div class="card mb-4 shadow">
        <div class="card-header custom-header">Ajouter fournisseur</div>
        <div class="card-body">
            <form method="POST" action="{{ route('fournisseurs.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="nom">Nom:</label>
                    <input type="text" name="nom" id="nom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="telephone">Téléphone:</label>
                    <input type="text" name="telephone" id="telephone" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="adresse">Adresse:</label>
                    <input type="text" name="adresse" id="adresse" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary" title="Ajouter">
                    <i class="fas fa-plus"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Tableau des fournisseurs -->
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fournisseurs as $fournisseur)
                <tr>
                    <td>{{ $fournisseur->id }}</td>
                    <td>{{ $fournisseur->nom }}</td>
                    <td>{{ $fournisseur->telephone }}</td>
                    <td>{{ $fournisseur->adresse }}</td>
                    <td>{{ $fournisseur->email }}</td>
                    <td>
                        <!-- Bouton Modifier -->
                        <button class="btn btn-sm btn-outline-primary me-1 editBtn"
                            data-id="{{ $fournisseur->id }}"
                            data-nom="{{ $fournisseur->nom }}"
                            data-telephone="{{ $fournisseur->telephone }}"
                            data-adresse="{{ $fournisseur->adresse }}"
                            data-email="{{ $fournisseur->email }}"
                            title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>

                        <!-- Bouton Supprimer -->
                        <button type="button"
                            class="btn btn-sm btn-outline-danger deleteBtn"
                            data-id="{{ $fournisseur->id }}"
                            data-nom="{{ $fournisseur->nom }}"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal"
                            title="Supprimer">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Modification -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="editForm">
        @csrf
        @method('PUT')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Modifier Fournisseur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="modal-id">
                <div class="mb-3">
                    <label for="modal-nom" class="form-label">Nom:</label>
                    <input type="text" class="form-control" id="modal-nom" name="nom" required>
                </div>
                <div class="mb-3">
                    <label for="modal-telephone" class="form-label">Téléphone:</label>
                    <input type="text" class="form-control" id="modal-telephone" name="telephone">
                </div>
                <div class="mb-3">
                    <label for="modal-adresse" class="form-label">Adresse:</label>
                    <input type="text" class="form-control" id="modal-adresse" name="adresse">
                </div>
                <div class="mb-3">
                    <label for="modal-email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="modal-email" name="email">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Modifier</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Modal Suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="deleteForm">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p>Voulez-vous vraiment supprimer le fournisseur <strong id="deleteNom"></strong> ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- JS Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Modifier fournisseur
        $('.editBtn').on('click', function () {
            const id = $(this).data('id');
            const nom = $(this).data('nom');
            const telephone = $(this).data('telephone');
            const adresse = $(this).data('adresse');
            const email = $(this).data('email');

            $('#modal-id').val(id);
            $('#modal-nom').val(nom);
            $('#modal-telephone').val(telephone);
            $('#modal-adresse').val(adresse);
            $('#modal-email').val(email);
            $('#editForm').attr('action', '/fournisseurs/' + id);
            $('#editModal').modal('show');
        });

        // Supprimer fournisseur
        $('.deleteBtn').on('click', function () {
            const id = $(this).data('id');
            const nom = $(this).data('nom');

            $('#deleteNom').text(nom);
            $('#deleteForm').attr('action', '/fournisseurs/' + id);
        });
    });
</script>
@endsection

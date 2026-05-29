@extends('layouts.layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Messages d'alerte -->
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif


 <form id="exportForm" method="GET" onsubmit="return setExportDate()" class="mb-3 d-flex align-items-center">
    <input type="date" id="exportDate" required class="form-control me-2" style="max-width: 200px;">
    <button type="submit" class="btn btn-danger">Exporter PDF</button>
</form>


<script>
function setExportDate() {
    const dateInput = document.getElementById('exportDate');
    if (!dateInput.value) return false;

    const form = document.getElementById('exportForm');
    form.action = `/entrees/export/pdf/${dateInput.value}`;

    return true;
}
</script>



    <!-- Section Catégories -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Choisissez une catégorie</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($categories as $categorie)
                <div class="col-md-3">
                    <div class="card category-card h-100 border-start border-primary border-4"
                         data-bs-toggle="modal"
                         data-bs-target="#modalEntree"
                         data-categorie-id="{{ $categorie->id }}">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h5 class="card-title mb-0">{{ $categorie->nom }}</h5>
                            <small class="text-muted">Cliquez pour ajouter une entrée</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h2 class="h5 mb-0">Filtrer les entrées</h2>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('entrees.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="categorie_id" class="form-label">Catégorie</label>
                    <select name="categorie_id" id="categorie_id" class="form-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="fournisseur_id" class="form-label">Fournisseur</label>
                    <select name="fournisseur_id" id="fournisseur_id" class="form-select">
                        <option value="">Tous les fournisseurs</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}" {{ request('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                {{ $fournisseur->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="date_debut" class="form-label">Date début</label>
                    <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>
                
                <div class="col-md-3">
                    <label for="date_fin" class="form-label">Date fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Appliquer les filtres
                    </button>
                    <a href="{{ route('entrees.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau des entrées -->
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Liste des entrées</h2>
            <div class="text-muted small">
                Affichage de {{ $entrees->firstItem() }} à {{ $entrees->lastItem() }} sur {{ $entrees->total() }} entrées
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Article</th>
                            <th>Catégorie</th>
                            <th>Fournisseur</th>
                            <th>Date réception</th>
                            <th class="text-end">Quantité</th>
                            <th class="text-end">Prix unitaire</th>
                            <th>Bon commande</th>
                             <th>Motif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entrees as $entree)
                        <tr>
                            <td>{{ $entree->article->nom }}</td>
                            <td>{{ $entree->article->categorie->nom }}</td>
                            <td>{{ $entree->fournisseur->nom }}</td>
                            <td>{{ $entree->date_reception->format('d/m/Y') }}</td>
                            <td class="text-end">{{ number_format($entree->quantite, 0, ',', ' ') }}</td>
                            <td class="text-end">{{ number_format($entree->prix_unitaire, 2, ',', ' ') }} MAD</td>
                            <td>{{ $entree->bon_commande ?? '-' }}</td>
                              <td>{{ $entree->motif }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal{{ $entree->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('entrees.destroy', $entree->id) }}" method="POST" 
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette entrée ?');">
                                        @csrf
                                        @method('DELETE')
                                       <!-- Bouton Supprimer avec modal -->
<button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{ $entree->id }}">
    <i class="fas fa-trash"></i>
</button>

                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Aucune entrée trouvée
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($entrees->hasPages())
            <div class="card-footer bg-light">
                {{ $entrees->appends(request()->except('page'))->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Ajout Entrée -->
<div class="modal fade" id="modalEntree" tabindex="-1" aria-labelledby="modalEntreeLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('entrees.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Nouvelle entrée en stock</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="categorie_id" id="categorie_id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="article_id" class="form-label">Article</label>
                            <select name="article_id" id="article_id" class="form-select" required>
                                <option value="">-- Sélectionnez un article --</option>
                            </select>
                            <small id="unite_text" class="form-text text-muted"></small>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select name="fournisseur_id" id="fournisseur_id" class="form-select" required>
                                <option value="">-- Sélectionnez un fournisseur --</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="date_reception" class="form-label">Date d'entrée</label>
                            <input type="date" name="date_reception" id="date_reception" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input type="number" name="quantite" id="quantite" class="form-control" min="1" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="prix_unitaire" class="form-label">Prix unitaire (MAD)</label>
                            <input type="number" name="prix_unitaire" id="prix_unitaire" class="form-control" step="0.01" min="0">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="num_bon_commande" class="form-label">N° Bon de commande</label>
                            <input type="text" name="bon_commande" id="num_bon_commande" class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="num_marche" class="form-label">N° Marché</label>
                            <input type="text" name="bon_marche" id="num_marche" class="form-control">
                        </div>
                        
                        <div class="col-12">
                            <label for="motif" class="form-label">Motif</label>
                            <textarea name="motif" id="motif" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals de modification (une par entrée) -->
@foreach($entrees as $entree)
<div class="modal fade" id="editModal{{ $entree->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('entrees.update', $entree->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Modifier l'entrée</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" name="article_id" value="{{ $entree->article_id }}">
                        
                        <div class="col-md-6">
                            <label class="form-label">Article</label>
                            <input type="text" class="form-control" value="{{ $entree->article->nom }}" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select name="fournisseur_id" class="form-select" required>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ $fournisseur->id == $entree->fournisseur_id ? 'selected' : '' }}>
                                        {{ $fournisseur->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input type="number" name="quantite" value="{{ $entree->quantite }}" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="prix_unitaire" class="form-label">Prix unitaire (MAD)</label>
                            <input type="number" name="prix_unitaire" value="{{ $entree->prix_unitaire }}" step="0.01" class="form-control">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="date_reception" class="form-label">Date de réception</label>
                            <input type="date" name="date_reception" value="{{ $entree->date_reception->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="num_bon_commande" class="form-label">N° Bon de commande</label>
                            <input type="text" name="bon_commande" value="{{ $entree->bon_commande }}" class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="num_marche" class="form-label">N° Marché</label>
                            <input type="text" name="bon_marche" value="{{ $entree->bon_marche }}" class="form-control">
                        </div>
                        
                        <div class="col-12">
                            <label for="motif" class="form-label">Motif</label>
                            <textarea name="motif" class="form-control" rows="2">{{ $entree->motif }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')

        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          Voulez-vous vraiment supprimer cette entrée ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const entreeId = button.getAttribute('data-id');
        const form = document.getElementById('deleteForm');

        form.action = `/entrees/${entreeId}`;
    });
</script>

<style>
    .category-card {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .table th {
        white-space: nowrap;
    }
    .modal-header {
        padding: 1rem 1.5rem;
    }
    .btn-close-white {
        filter: invert(1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des cartes de catégorie
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            const categorieId = this.getAttribute('data-categorie-id');
            document.getElementById('categorie_id').value = categorieId;
            
            // Réinitialiser et charger les articles
            const articleSelect = document.getElementById('article_id');
            articleSelect.innerHTML = '<option value="">-- Chargement... --</option>';
            document.getElementById('unite_text').textContent = '';
            
            fetch(`/get-articles/${categorieId}`)
                .then(response => response.json())
                .then(data => {
                    articleSelect.innerHTML = '<option value="">-- Sélectionnez un article --</option>';
                    data.forEach(article => {
                        const option = document.createElement('option');
                        option.value = article.id;
                        option.textContent = article.nom;
                        option.dataset.unite = article.unite ? article.unite.nom : '';
                        articleSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    articleSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                    console.error("Erreur AJAX:", error);
                });
        });
    });
    
    // Affichage de l'unité de mesure
    document.getElementById('article_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const uniteText = document.getElementById('unite_text');
        uniteText.textContent = selectedOption.dataset.unite 
            ? `Unité: ${selectedOption.dataset.unite}` 
            : '';
    });
    
    // Définir la date du jour par défaut
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date_reception').value = today;
});
</script>
@endsection
@extends('layouts.layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Alertes -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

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

    <!-- Export PDF -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h3 class="h6 mb-0"><i class="fas fa-file-export me-2"></i>Export PDF</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sorties.export.pdf') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Date spécifique</label>
                    <input type="date" name="date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Division</label>
                    <select name="division_id" class="form-select">
                        <option value="">Toutes divisions</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">{{ $division->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-file-pdf me-1"></i> Exporter PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Carte Nouvelle Sortie -->
    <div class="card shadow-sm mb-4 border-danger">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">
                <i class="fas fa-sign-out-alt me-2"></i> Nouvelle Sortie
            </h2>
            <button class="btn btn-sm btn-light" onclick="resetForm()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
        <div class="card-body">
            <form action="{{ route('sorties.store') }}" method="POST" id="sortieForm">
                @csrf
                <div class="row g-3">
                    <!-- Catégorie -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Catégorie</label>
                        <select name="categorie_id" id="categorie_id" class="form-select">
                            <option value="" selected>Toutes catégories</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Article -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Article</label>
                        <select name="article_id" id="article_id" class="form-select" required>
                            <option value="" selected disabled>-- Choisir un article --</option>
                            @foreach($articles as $article)
                                <option value="{{ $article->id }}" 
                                        data-category="{{ $article->categorie_id }}"
                                        data-stock="{{ $article->quantite }}"
                                        data-unite="{{ $article->unite->nom }}"
                                        {{ old('article_id') == $article->id ? 'selected' : '' }}>
                                    {{ $article->nom }} (Stock: {{ $article->quantite }})
                                </option>
                            @endforeach
                        </select>
                        <div class="mt-1">
                            <small class="text-muted">
                                <span id="stockText">Stock: --</span>
                                <span id="uniteText" class="fst-italic ms-1"></span>
                            </small>
                        </div>
                    </div>

                    <!-- Quantité -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Quantité</label>
                        <div class="input-group">
                            <input type="number" name="quantite" class="form-control" 
                                   min="1" value="{{ old('quantite', 1) }}" required>
                            <span class="input-group-text bg-light" id="uniteSymbole">
                                {{ old('article_id') ? $articles->firstWhere('id', old('article_id'))?->unite->nom ?? '--' : '--' }}
                            </span>
                        </div>
                    </div>

                    <!-- Division -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Division</label>
                        <select name="division_id" class="form-select" required>
                            <option value="" selected disabled>-- Choisir --</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                                    {{ $division->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date</label>
                        <input type="date" name="date_sortie" class="form-control" 
                               value="{{ old('date_sortie', now()->format('Y-m-d')) }}" required>
                    </div>

                    <!-- Motif -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Motif</label>
                        <textarea name="motif" class="form-control" rows="2" required>{{ old('motif') }}</textarea>
                    </div>

                    <!-- Bouton -->
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-danger w-100 py-2">
                            <i class="fas fa-check-circle me-2"></i> Valider la Sortie
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h3 class="h6 mb-0"><i class="fas fa-filter me-2"></i>Filtres</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('sorties.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Date début</label>
                        <input type="date" name="date_debut" class="form-control" 
                               value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date fin</label>
                        <input type="date" name="date_fin" class="form-control" 
                               value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">Toutes</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" 
                                    {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Division</label>
                        <select name="division_id" class="form-select">
                            <option value="">Toutes</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" 
                                    {{ request('division_id') == $division->id ? 'selected' : '' }}>
                                    {{ $division->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i> Filtrer
                        </button>
                        <a href="{{ route('sorties.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo me-1"></i> Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Historique -->
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">
                <i class="fas fa-history me-2"></i> Historique des Sorties
            </h2>
            <div class="text-muted small">
                Affichage de {{ $sorties->firstItem() }} à {{ $sorties->lastItem() }} sur {{ $sorties->total() }}
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Division</th>
                            <th>Article</th>
                            <th class="text-end">Quantité</th>
                            <th>Motif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sorties as $sortie)
                        <tr>
                            <td>{{ $sortie->date_sortie->format('d/m/Y') }}</td>
                            <td>{{ $sortie->division->nom }}</td>
                            <td>
                                {{ $sortie->article->nom }}
                                <small class="text-muted d-block">{{ $sortie->categorie->nom }}</small>
                            </td>
                            <td class="text-end">
                                {{ $sortie->quantite }}
                                <small class="text-muted">{{ $sortie->article->unite->nom }}</small>
                            </td>
                            <td>{{ Str::limit($sortie->motif, 30) }}</td>
                            <td>
                                <div class="d-flex">
                                    <!-- Bouton Modifier -->
                                   <button class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal{{ $sortie->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    
                                    
                                    <!-- Bouton Supprimer -->
                                    <button class="btn btn-sm btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $sortie->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Aucune sortie enregistrée
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sorties->hasPages())
            <div class="card-footer">
                {{ $sorties->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modals -->
@foreach($sorties as $sortie)
<!-- Modal de Modification -->
<div class="modal fade" id="editModal{{ $sortie->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sorties.update', $sortie->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Modifier la sortie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" name="quantite" class="form-control" 
                               value="{{ $sortie->quantite }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif</label>
                        <textarea name="motif" class="form-control" rows="3" required>{{ $sortie->motif }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date_sortie" class="form-control" 
                               value="{{ $sortie->date_sortie->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Suppression -->
<div class="modal fade" id="deleteModal{{ $sortie->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sorties.destroy', $sortie->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer cette sortie ?</p>
                    <p><strong>Article:</strong> {{ $sortie->article->nom }}</p>
                    <p><strong>Quantité:</strong> {{ $sortie->quantite }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorieSelect = document.getElementById('categorie_id');
    const articleSelect = document.getElementById('article_id');
    const stockText = document.getElementById('stockText');
    const uniteText = document.getElementById('uniteText');
    const uniteSymbole = document.getElementById('uniteSymbole');
    const quantiteInput = document.querySelector('input[name="quantite"]');

    // Filtrage des articles par catégorie
    categorieSelect.addEventListener('change', function () {
        const categoryId = this.value;
        const options = articleSelect.options;
        
        for (let i = 1; i < options.length; i++) {
            const option = options[i];
            const show = !categoryId || option.dataset.category === categoryId;
            option.hidden = !show;
            
            if (option.selected && !show) {
                articleSelect.selectedIndex = 0;
                updateArticleInfo();
            }
        }
    });

    // Mise à jour des infos stock/unite
    articleSelect.addEventListener('change', updateArticleInfo);
    
    function updateArticleInfo() {
        const selected = articleSelect.options[articleSelect.selectedIndex];
        if (selected && selected.value) {
            stockText.textContent = `Stock: ${selected.dataset.stock}`;
            uniteText.textContent = selected.dataset.unite;
            uniteSymbole.textContent = selected.dataset.unite;
            quantiteInput.max = selected.dataset.stock;
        } else {
            stockText.textContent = 'Stock: --';
            uniteText.textContent = '';
            uniteSymbole.textContent = '--';
        }
    }

    // Initialisation pour les anciennes valeurs
    @if(old('categorie_id'))
        categorieSelect.dispatchEvent(new Event('change'));
        
        @if(old('article_id'))
            setTimeout(() => {
                articleSelect.value = "{{ old('article_id') }}";
                updateArticleInfo();
            }, 100);
        @endif
    @endif
});

function resetForm() {
    const form = document.getElementById('sortieForm');
    form.reset();
    document.getElementById('categorie_id').selectedIndex = 0;
    document.getElementById('article_id').selectedIndex = 0;
    document.getElementById('categorie_id').dispatchEvent(new Event('change'));
    document.getElementById('stockText').textContent = 'Stock: --';
    document.getElementById('uniteText').textContent = '';
    document.getElementById('uniteSymbole').textContent = '--';
}
</script>
@endsection
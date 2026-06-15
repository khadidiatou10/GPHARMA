@extends('layouts.app')
@section('title', 'Nouveau produit')

@section('content')
<h1>Ajouter un produit</h1>

<form action="{{ route('produits.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nom du produit *</label>
        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
               value="{{ old('nom') }}">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie *</label>
        <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
            <option value="">-- Choisir une catégorie --</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
        @error('categorie_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Prix (€) *</label>
            <input type="number" step="0.01" name="prix" class="form-control" value="{{ old('prix', 0) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Quantité initiale *</label>
            <input type="number" name="quantite" class="form-control" value="{{ old('quantite', 0) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Stock minimum (alerte) *</label>
            <input type="number" name="stock_minimum" class="form-control" value="{{ old('stock_minimum', 5) }}">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
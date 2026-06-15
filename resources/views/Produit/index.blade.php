@extends('layouts.app')
@section('title', 'Produits')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des produits</h1>
    <a href="{{ route('produits.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nouveau produit
    </a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produits as $produit)
        <tr class="{{ $produit->estEnRuptureImminente() ? 'table-warning' : '' }}">
            <td>{{ $produit->nom }}</td>
            <td>{{ $produit->categorie->nom }}</td>
            <td>{{ $produit->prix }} FCFA</td>
            <td>
                {{ $produit->quantite }}
                @if($produit->estEnRuptureImminente())
                    <span class="badge bg-warning text-dark">Stock faible</span>
                @endif
            </td>
            <td>
                <a href="{{ route('produits.show', $produit) }}" class="btn btn-sm btn-info">Voir</a>
                <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('produits.destroy', $produit) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Supprimer ?')" class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
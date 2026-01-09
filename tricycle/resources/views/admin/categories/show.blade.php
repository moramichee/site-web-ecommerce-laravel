@extends('admin.layouts.app')

@section('title', 'Détails de la catégorie: ' . $category->name)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Détails de la catégorie: {{ $category->name }}</h1>
        <div>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/no-image.jpg') }}" alt="Pas d'image" class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;">
                    @endif
                </div>
                <div class="col-md-8">
                    <h3 class="mb-3">{{ $category->name }}</h3>
                    <p class="text-muted"><strong>ID:</strong> {{ $category->id }}</p>
                    <p><strong>Description:</strong> {{ $category->description ?? 'Aucune description.' }}</p>
                    <p><strong>Nombre de produits associés:</strong> {{ $category->products_count }}</p>
                    <p><strong>Créée le:</strong> {{ $category->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Dernière mise à jour:</strong> {{ $category->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mb-3">Produits dans cette catégorie</h3>
    @if($category->products->isEmpty())
        <div class="alert alert-info" role="alert">
            Aucun produit associé à cette catégorie pour le moment.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du produit</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Actif</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price, 2) }} X0F</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if($product->active)
                                <i class="fas fa-check-circle text-success"></i>
                            @else
                                <i class="fas fa-times-circle text-danger"></i>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info btn-sm" title="Voir produit">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
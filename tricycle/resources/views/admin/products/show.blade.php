@extends('admin.layouts.app')

@section('title', 'Détails du produit: ' . $product->name)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Détails du produit: {{ $product->name }}</h1>
        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/no-image.jpg') }}"
                         alt="{{ $product->name }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <h3 class="mb-3">{{ $product->name }}</h3>
                    <p class="text-muted"><strong>ID:</strong> {{ $product->id }}</p>
                    <p><strong>Description:</strong> {{ $product->description }}</p>
                    <p><strong>Catégorie:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                    <p><strong>Prix:</strong> {{ number_format($product->price, 2) }} X0F</p>
                    <p><strong>Stock:</strong> {{ $product->stock }}</p>
                    <p><strong>En vedette:</strong>
                        @if($product->featured)
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Oui</span>
                        @else
                            <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Non</span>
                        @endif
                    </p>
                    <p><strong>Actif:</strong>
                        @if($product->active)
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Oui</span>
                        @else
                            <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Non</span>
                        @endif
                    </p>
                    <p><strong>Créé le:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Dernière mise à jour:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

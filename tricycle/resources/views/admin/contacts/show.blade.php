@extends('admin.layouts.app')

@section('title', 'Message de ' . $contact->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">
        ← Retour à la liste
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ $contact->subject }}</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h6>Message :</h6>
                <div class="p-3 bg-light rounded">
                    {!! nl2br(e($contact->message)) !!}
                </div>
            </div>
            <div class="col-md-4">
                <h6>Informations :</h6>
                <p><strong>Nom :</strong> {{ $contact->name }}</p>
                <p><strong>Email :</strong> {{ $contact->email }}</p>
                <p><strong>Date :</strong> {{ $contact->created_at->format('d/m/Y à H:i') }}</p>
                
                <div class="mt-3">
                    <a href="mailto:{{ $contact->email }}" class="btn btn-primary">
                        Répondre par email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
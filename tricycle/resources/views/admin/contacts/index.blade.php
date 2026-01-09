@extends('admin.layouts.app')

@section('title', 'Messages')

@section('content')
<div class="mb-4">
    <h1 class="h3">Messages de contact</h1>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Liste des messages</h5>
    </div>
    <div class="card-body p-0">
        @if($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Sujet</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->subject, 50) }}</td>
                                <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        Voir
                                    </a>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Supprimer ce message ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">Aucun message trouvé</p>
            </div>
        @endif
    </div>
    @if($contacts->hasPages())
        <div class="card-footer">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection
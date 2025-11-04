@extends('layouts.app')

@section('title', 'Liste des Partenaires')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2>🤝 Gestion des Partenaires</h2>
                    <a href="{{ route('partenaires.create') }}" class="btn btn-primary">➕ Ajouter un Partenaire</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>🏢 Institution</th>
                                <th>🏷️ Type</th>
                                <th>📅 Convention signée</th>
                                <th>✅ Actif ?</th>
                                <th>🏙️ Ville</th>
                                <th class="text-center">⚙️ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($partenaires as $partenaire)
                                <tr>
                                    <td>{{ $partenaire->nom_institution }}</td>
                                    <td>{{ ucfirst($partenaire->type) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($partenaire->convention_signee)->format('d/m/Y') }}</td>
                                    <td>{{ $partenaire->partenariat_actif ? 'Oui' : 'Non' }}</td>
                                    <td>{{ $partenaire->city }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('partenaires.edit', $partenaire) }}" class="btn btn-warning btn-sm">✏️ Modifier</a>
                                        <form action="{{ route('partenaires.destroy', $partenaire) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce partenaire ?')">🗑️ Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Aucun partenaire enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $partenaires->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

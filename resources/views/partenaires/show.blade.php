@extends('layouts.app')

@section('title', 'Détails du Partenaire')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h2>🏢 {{ $partenaire->nom_institution }}</h2>
                </div>
                <div class="card-body">
                    <p><strong>Type :</strong> {{ ucfirst($partenaire->type) }}</p>
                    <p><strong>Convention signée :</strong> {{ \Carbon\Carbon::parse($partenaire->convention_signee)->format('d/m/Y') }}</p>
                    <p><strong>Actif :</strong> {{ $partenaire->partenariat_actif ? 'Oui' : 'Non' }}</p>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('partenaires.index') }}" class="btn btn-secondary">⬅️ Retour</a>
                        <a href="{{ route('partenaires.edit', $partenaire) }}" class="btn btn-warning">✏️ Modifier</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

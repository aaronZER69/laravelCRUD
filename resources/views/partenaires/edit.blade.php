@extends('layouts.app')

@section('title', 'Modifier un Partenaire')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h2>✏️ Modifier le Partenaire</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('partenaires.update', $partenaire) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nom institution --}}
                        <div class="mb-3">
                            <label for="nom_institution" class="form-label">🏢 Nom de l'institution *</label>
                            <input type="text" class="form-control @error('nom_institution') is-invalid @enderror"
                                   id="nom_institution" name="nom_institution"
                                   value="{{ old('nom_institution', $partenaire->nom_institution) }}">
                            @error('nom_institution')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Type --}}
                        <div class="mb-3">
                            <label for="type" class="form-label">🏷️ Type d'institution *</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type">
                                <option value="">Choisir un type</option>
                                @foreach(['école', 'université', 'association', 'entreprise'] as $t)
                                    <option value="{{ $t }}" {{ old('type', $partenaire->type) == $t ? 'selected' : '' }}>
                                        {{ ucfirst($t) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Convention signée --}}
                        <div class="mb-3">
                            <label for="convention_signee" class="form-label">📅 Date de signature *</label>
                            <input type="date"
                                   class="form-control @error('convention_signee') is-invalid @enderror"
                                   id="convention_signee" name="convention_signee"
                                   value="{{ old('convention_signee', $partenaire->convention_signee) }}">
                            @error('convention_signee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Actif --}}
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="partenariat_actif" name="partenariat_actif"
                                   value="1" {{ old('partenariat_actif', $partenaire->partenariat_actif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="partenariat_actif">✅ Partenariat actif</label>
                        </div>

                        {{-- City --}}
                        <div class="mb-3">
                            <label for="city" class="form-label">🏙️ Ville</label>
                            <input type="text" 
                                   class="form-control @error('city') is-invalid @enderror" 
                                   id="city" 
                                   name="city" 
                                   value="{{ old('city', $partenaire->city) }}"
                                   placeholder="Entrez la ville">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('partenaires.index') }}" class="btn btn-secondary">⬅️ Annuler</a>
                            <button type="submit" class="btn btn-warning">💾 Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

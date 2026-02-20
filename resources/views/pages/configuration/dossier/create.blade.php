@extends('layout.master')
@section('title', 'Créer un dossier')

@section('main-content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Créer un nouveau dossier</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('folders.store') }}" method="POST">
                @csrf
                @if(isset($parent))
                    <input type="hidden" name="parent_id" value="{{ $parent->id }}">
                    <p>Créer un sous-dossier pour : <strong>{{ $parent->r_nom }}</strong></p>
                @endif

                <div class="mb-3">
                    <label for="r_nom" class="form-label">Nom du dossier</label>
                    <input type="text" name="r_nom" id="r_nom" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Créer le dossier</button>
                <a href="{{ isset($parent) ? route('folders.show', $parent) : route('folders.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection

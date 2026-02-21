@extends('layout.master')
@section('title', 'Modifier le dossier')

@section('main-content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Modifier le dossier</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('folders.update', $folder) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="r_nom" class="form-label">Nom du dossier</label>
                    <input type="text" name="r_nom" id="r_nom" class="form-control" 
                           value="{{ $folder->r_nom }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ $folder->parent ? route('folders.show', $folder->parent) : route('folders.list') }}" 
                   class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection

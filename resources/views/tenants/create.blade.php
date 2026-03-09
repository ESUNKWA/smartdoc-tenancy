<div class="container">
    <h2>Créer un nouveau tenant</h2>

    <form action="{{ route('tenants.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="id" class="form-label">ID du tenant</label>
            <input type="text" name="id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nom de l'entreprise</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Créer le tenant</button>
    </form>
</div>
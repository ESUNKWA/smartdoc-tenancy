<!-- resources/views/tenants/index.blade.php -->

<div class="container">
    <h3>Liste des tenants</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('tenants.create') }}" class="btn btn-success mb-3">Créer un nouveau tenant</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom de l'entreprise</th>
                <th>Domain</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenants as $tenant)
            <tr>
                <td>{{ $tenant->id }}</td>
                <td>{{ $tenant->data['company_name'] ?? '-' }}</td>
                <td>{{ $tenant->domains->pluck('domain')->join(', ') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

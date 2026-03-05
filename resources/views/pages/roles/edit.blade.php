@extends('layout.master')
@section('title', 'Éditer le rôle')
@section('main-content')

<div class="container-fluid">

    <!-- Form Validation start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column gap-2">
                    <h5>{{ isset($role) ? 'Éditer le rôle' : 'Créer un rôle' }}</h5>

                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <span class="alert-icon"><span class="visually-hidden">Warning</span></span>
                            <p> {{ session('success') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                        </div>
                    @endif  
                        

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                   
                    <form method="POST" action="{{ isset($role) ? route('roles.update', $role) : route('roles.store') }}">
                        @csrf
                        @if(isset($role)) @method('PUT') @endif
                        <input type="text" name="name" value="{{ $role->name ?? '' }}" class="form-control" placeholder="Nom du rôle" required>
                        <h4>Permissions :</h4>
                        @foreach($permissions as $permission)
                            <label>
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                {{ isset($role) && $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                {{ $permission->name }}
                            </label><br>
                        @endforeach
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form> 

                </div>
            </div>
        </div>
    </div>
    <!-- Form Validation end -->
@endsection
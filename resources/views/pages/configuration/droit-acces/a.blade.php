@extends('layouts.backend')



@section('css')

  <!-- Page JS Plugins CSS -->
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-responsive-bs5/css/responsive.bootstrap5.min.css') }}">
@endsection

@section('js')
  <!-- jQuery (required for DataTables plugin) -->
  <script src="{{ asset('js/lib/jquery.min.js') }}"></script>

  <!-- Page JS Plugins -->
  <script src="{{ asset('js/plugins/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-bs5/js/buttons.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-jszip/jszip.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-pdfmake/pdfmake.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-pdfmake/vfs_fonts.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/buttons.print.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/buttons.html5.min.js') }}"></script>

  <!-- Page JS Code -->
  @vite(['resources/js/pages/datatables.js'])
@endsection

@section('content')

  <!-- Page Content -->
  <div class="content">
    <div class="block block-rounded">
      <div class="block-header block-header-default">
        <h3 class="block-title">
          Droits d'accès pour les documents
        </h3>
        <a type="button" class="btn btn-outline-primary me-1 mb-1" href="{{ route('droit.acces.create') }}">
          <i class="fa fa-plus opacity-50 me-1"></i> Nouveau
        </a>
      </div>
      <div class="block-content block-content-full">
        <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
        <table class="table table-bordered table-striped table-vcenter js-dataTable-buttons">
          <thead>
            <tr>
              <th class="text-center" style="width: 80px;">Tpe de droit</th>
              <th class="d-none d-sm-table-cell" style="width: 30%;">Description</th>
              <th style="width: 15%;">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($droits as $droit)
              <tr>
                <td class="text-left">{{ $droit->r_type_droit }}</td>
                <td class="text-left">{{ $droit->r_description }}</td>

                <td class="text-center">
                    <div class="btn-group">
                        <a type="button" class="btn btn-sm btn-primary" href="{{ route('droit.acces.edit', ['id' => $droit->id]) }}" data-bs-toggle="tooltip" title="Visualiser">
                            <i class="fa fa-eye"></i>
                          </a>
                        <a type="button" class="btn btn-sm btn-info" href="{{ route('droit.acces.edit', ['id' => $droit->id]) }}" data-bs-toggle="tooltip" title="Editer">
                          <i class="fa fa-pencil-alt"></i>
                        </a>
                        <a type="button" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Suprimer">
                          <i class="fa fa-times"></i>
                        </a>
                    </div>

                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- END Page Content -->
@endsection

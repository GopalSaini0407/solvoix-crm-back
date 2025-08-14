@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Manage Roles</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Roles</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                  <h3 class="card-title">Roles</h3>
                  <a class="btn btn-primary btn-sm" href="{{ route('admin.role.create.index')}}" data-target="#modal-default" data-toggle="modal"><small><i class="fa fa-plus"></i></small> Add New</a>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" id="roles-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
              </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col-12 -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
 @endsection
 @section('scripts')
<script type="text/javascript">
  $(function() {
        $('#roles-table').DataTable({
            ajax: '{{ route("admin.role.list") }}',
            columns : [
                { data : "name"},
                { data : "status" },
                {
                    "mRender": function (data, type, row) 
                    {
                      var html = '';
                      if(row.id != 1)
                      {
                        html += `<a class="btn btn-default btn-sm" href="{{ URL::to('admin/role/update')}}/${row.id}" data-target="#modal-default" data-toggle="modal"><i class="fa fa-edit text-primary"></i></a>`;
                        html += `<a class="btn btn-default btn-sm deleteEntry" href="{{ URL::to('admin/role/delete')}}/${row.id}"><i class="fa fa-trash text-danger"></i></a>`;
                        html += `<a class="btn btn-default btn-sm" href="{{ URL::to('admin/role/permissions')}}/${row.id}"><i class="fa fa-user-secret text-info"></i></a>`;
                      }
                        return html;
                    }, orderable: false
                }
          ],
            order : [[0, 'desc']]
        });
    });

    $('#roles-table').on('click', '.deleteEntry', function(e){
        e.preventDefault();
        var href = $(this).attr('href');
        showDeleteAlert()
            .then(() => $.get(href, () => reloadTable('roles-table')));
    });

</script>
@endsection
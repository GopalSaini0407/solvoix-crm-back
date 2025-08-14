@extends('admin.layouts.master')
@section('content')
{{! $user = Auth::guard('admin')->user() }}
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">All Admin Users</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Admin Users</li>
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
                  <h3 class="card-title">Admin Users</h3>
                    @include('admin.includes.info-box')
                    @if(\MyHelper::hasAccess("admin/admin/create") === true)
                    <a href="{{ route('admin.admin.create') }}" class="btn btn-primary btn-sm" data-target="#modal-default" data-toggle="modal"><small><i class="fa fa-plus"></i></small> Create User</a>
                    @endif
                </div>
              </div>
              <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" style="width:100%;white-space:nowrap;" id="admin-table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Registered On</th>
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
    var admin_id = "{{ $user->id }}";
    $('#admin-table').DataTable({
        ajax: '{{ route("admin.admin.listings") }}',
        deferLoading: 0,
        columns : [
            {
                "mRender": function (data, type, row) 
                {
                    var html = '';
                    if(row.id != 1)
                    {
                        @if(\MyHelper::hasAccess("admin/admin/update") === true)
                            html  += `<a href="{{ URL::to("admin/admin/update") }}/${row.id}" data-target="#modal-default" data-toggle="modal"><i class="fa fa-edit fa-fw"></i></a>`;
                        @endif
                        @if(\MyHelper::hasAccess("admin/admin/delete") === true)
                            if(admin_id != row.id ) {
                                html  += `<a class="delete" href="{{ URL::to("admin/admin/delete") }}/${row.id}"><i class="fa fa-trash fa-fw"></i></a>`;
                            }
                        @endif
                        @if(\MyHelper::hasAccess("admin/admin/change-password") === true)
                            html  += `<a href="{{ URL::to("admin/admin/change-password") }}/${row.id}" data-target="#modal-default" data-toggle="modal"><i class="fa fa-key fa-fw"></i></a>`;
                        @endif
                        @if(\MyHelper::hasAccess("admin/admin/permission") === true)
                            if(row.role_id != "{{ config('app.excludeRoleId') }}" ) {
                                html  += `<a href="{{ URL::to("admin/admin/permission") }}/${row.id}"><i class="fa fa-universal-access fa-fw"></i></a>`;
                            }
                        @endif
                    }
                    return html;
                }, orderable: false
            },
            { data : "name", "name" : "admins.name"},
            { data : "email", name : "admins.email" },
            { data : "mobile", name : "admins.mobile" },
            { data : "status", name : "admins.status", render:function( data, type, row){
                if(data == 1)
                    return "Active";
                else
                    return "In-Active";
            }},
            { data : "created_at", name : "admins.created_at", render: function(data, type, row){
                if(data !== null)
                    return moment(data).format("DD MMM, YYYY");
                return '';
            } },
           
        ],
        // order : [[0, 'desc']]
    });
</script>
@endsection
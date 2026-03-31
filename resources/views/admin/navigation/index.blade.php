@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Manage Navigations</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Navigations</li>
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
                  <h3 class="card-title">Navigations</h3>
                  <a class="btn btn-primary btn-sm" href="{{ route('admin.navigation.create.index')}}"><small><i class="fa fa-plus"></i></small> Add New</a>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" id="navigation-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Path</th>
                            <th>Show in Menu</th>
                            <th>Show in Permission</th>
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
        $('#navigation-table').DataTable({
            ajax: '{{ route("admin.navigation.list") }}',
            columns : [
                { data : "name"},
                { data : "action_path"},
                { data : "show_in_menu"},
                { data : "show_in_permission"},
                { data : "status"},
                {
                    "mRender": function (data, type, row) 
                    {
                        var html = '';
                        
                        @if(\MyHelper::hasAccess('admin/navigation/update'))
                          html += `<a class="btn" href="{{ route('admin.navigation.update')}}/${row.id}"><i class="fa fa-edit"></i></a>`;
                        @endif
                        
                        @if(\MyHelper::hasAccess('admin/navigation/delete'))
                          html += `<a class="btn deleteEntry" href="{{ route('admin.navigation.delete')}}/${row.id}"><i class="fa fa-trash text-danger"></i></a>`;
                        @endif
                        return html;
                    }, orderable: false
                }
          ],
            order : [[0, 'desc']]
        });
    });
  
    $('#navigation-table').on('click', '.deleteEntry', function(e){
        e.preventDefault();
        var href = $(this).attr('href');
        showDeleteAlert()
            .then(() => $.get(href, () => reloadTable('navigation-table')));
    });

</script>
@endsection
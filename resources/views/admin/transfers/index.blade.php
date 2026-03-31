@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Manage Transfers</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Transfers</li>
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
                  <h3 class="card-title">Transfers</h3>
                  <a class="btn btn-primary btn-sm" href="{{ route('admin.transfers.create.index')}}"><small><i class="fa fa-plus"></i></small> Add New</a>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" id="transfer-table">
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Vehicle Type</th>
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
        $('#transfer-table').DataTable({
            ajax: '{{ route("admin.transfers.list") }}',
            columns : [
                { data : "vehicle_name"},
                { data : "vehicle_type"},
                {
                    "mRender": function (data, type, row) 
                    {
                        var html = '';
                        
                        return html;
                    }, orderable: false
                }
          ],
            order : [[0, 'desc']]
        });
    });
</script>
@endsection
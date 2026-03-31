@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Permission</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Permission</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <p class="alert alert-block alert-danger message_box d-none alert-dismissible"></p>
        <form class="form-horizontal" id="permission-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="navigation_id[]" value="1">
            <div class="container-fluid">
                <div class="row">
                    @if(count($navigations))
                        <div class="col-12">
                            @if(MyHelper::hasAccess("admin/role/permission") === true)
                                @if(request()->segment(4) != config("app.excludeRoleId")) 
                                    <div class="form-group">
                                        <div class="col-sm-offset-2 col-sm-6">
                                            <button type="button" class="btn btn-danger updatePermissionBtn">Update Permission</button>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                        @foreach($navigations as $key => $value)
                            <div class="col-md-6">
                                <div class="card permission-card" id="permission-user-{{ $value['id'] }}">
                                    <div class="card-header">
                                        <h3 class="card-title"><input type="checkbox" id="chkAll_{{ $value['id'] }}" name="navigation_id[]" value="{{ $value['id'] }}" class="checkAll" {{ $key == 0 ? "disabled" : "" }} {{ $key == 0 ? "checked" : (in_array($value["id"], $rolePermissions) ? "checked" : "") }} />  {{ $value['name'] }}</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @if(isset($value["children"]) && count($value["children"]))
                                                @foreach($value["children"] as $row)
                                                    <label class="col-sm-4 small_label"><input type="checkbox" id="chkAll_{{ $row['id'] }}" name="navigation_id[]" value="{{ $row['id'] }}"  {{ in_array($row['id'], $rolePermissions) ? 'checked' : '' }}/>  {{ $row['name'] }}</label> 
                                                    @if(isset($row["children"]) && count($row["children"]))
                                                        @foreach($row["children"] as $rowVal)
                                                            <label class="col-sm-4 small_label"><input type="checkbox" id="chkAll_{{ $rowVal['id'] }}" name="navigation_id[]" value="{{ $rowVal['id'] }}"  {{ in_array($rowVal['id'], $rolePermissions) ? 'checked' : '' }}/>  {{ $rowVal['name'] }}</label>              
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-12 pull-right">
                            @if(MyHelper::hasAccess("admin/role/permission") === true)
                                @if(request()->segment(4) != config("app.excludeRoleId")) 
                                    <div class="form-group">
                                        <div class="col-sm-offset-2 col-sm-6">
                                            <button type="button" class="btn btn-danger updatePermissionBtn">Update Permission</button>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script type="text/javascript">
        $(function() {
            $(document).on('click','.updatePermissionBtn',function(e){
                e.preventDefault()
                $.ajax({
                    url: "{{ route('admin.role.permission', ['id' => request()->segment(4) ]) }}",
                    data: $('#permission-form').serialize(),
                    dataType: 'json',
                    type: 'POST',
                    beforeSend: function()
                    {
                        $('#updatePermissionBtn').attr('disabled',true)
                        $('.message_box').html('').removeClass('alert-success').addClass('d-none alert-danger')
                    },
                    error: function(jqXHR, exception){
                        $('#updatePermissionBtn').attr('disabled',false)
                        var msg = formatErrorMessage(jqXHR, exception)
                        $('.message_box').html(msg).removeClass('d-none')
                    },
                    success: function (data)
                    {
                        $('#updatePermissionBtn').attr('disabled',false)
                        $('.message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success')
                        window.location.replace('{{ route("admin.roles.index")}}')
                    }
                })
            })

            $(document).on('change', '.checkAll', function(e){
                var ContainerID = $(this).val();
                var status = this.checked ? true : false;
                $("#permission-user-"+ContainerID).find("input[type=checkbox]").each(function(){
                    this.checked = status;
                })  
            });
        });
    </script>
@endsection

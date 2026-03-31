@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Update Navigations</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('admin.navigation.index')}}">Navigations</a></li>
              <li class="breadcrumb-item active">Update Navigations</li>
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
           <div class="col-md-12">
              <p class="alert alert-block alert-danger message_box d-none alert-dismissible"></p>
              <form class="form-horizontal" id="update-form" enctype="multipart/form-data">
                @csrf
              <div class="form-group">
                  <label for="navigation_name" class="col-sm-4 control-label">Navigation Name<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" name="navigation_name" placeholder1="Navigation Name" value="{{ $navigation->name }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="action_path" class="col-sm-4 control-label">Action Path<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" name="action_path" placeholder1="Action Path" value="{{ $navigation->action_path }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="navigation_icon" class="col-sm-4 control-label">Icon</label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" name="navigation_icon" placeholder1="Icon" value="{{ $navigation->icon }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="navigation_priority" class="col-sm-4 control-label">Priority<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                    <input type="text" class="form-control" name="navigation_priority" placeholder1="Priority" value="{{ $navigation->priority }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="parent_navigation" class="col-sm-4 control-label">Parent Navigation</label>
                  <div class="col-sm-7">
                      <select class="form-control" name="parent_navigation" data-placeholder="No Parent Navigation"  style="width:100%">
                        <option></option>
                        @if($navigations->isNotEmpty())
                          @foreach($navigations as $key => $value)
                            <option value="{{ $value->id }}"  {{ ($navigation->parent_id == $value->id) ? 'selected="selected"' : ''}}> {{ $value->name }} </option>
                          @endforeach
                        @endif
                      </select>
                  </div>
                </div>
                
                <div class="form-group">
                  <label for="show_in_menu" class="col-sm-4 control-label">Show in Menu<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                      <select class="form-control" name="show_in_menu">
                        @php $action_array = [0=>'No',1=>'Yes'] @endphp
                        @foreach($action_array as $key => $status)
                          <option value="{{ $key }}"  {{ ($navigation->show_in_menu == $key) ? 'selected="selected"' : ''}}>{{ $status }}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="show_in_permission" class="col-sm-4 control-label">Show in Permission<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                      <select class="form-control" name="show_in_permission">
                        @foreach($action_array as $key => $status)
                          <option value="{{ $key }}"  {{ ($navigation->show_in_permission == $key) ? 'selected="selected"' : ''}}>{{ $status }}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="navigation_status" class="col-sm-4 control-label">Status<i class="has-error">*</i></label>
                  <div class="col-sm-7">
                      <select class="form-control" name="navigation_status">
                        @php $action_status = [0=>'Inactive',1=>'Active'] @endphp
                        @foreach($action_status as $key => $status)
                          <option value="{{ $key }}"  {{ ($navigation->status == $key) ? 'selected="selected"' : ''}}>{{ $status }}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-4 col-sm-7">
                    <button type="button" class="btn btn-primary" id="navigationModalUpdateBtn">Update</button>
                  </div>
                </div>
              </form>
           </div>
        </div>
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    $("#update_navigation_modal_box [name=parent_navigation]").select2({allowClear: true});
    $("#update_navigation_modal_box").on('click','#navigationModalUpdateBtn',function(e){
       e.preventDefault();
       $.ajax({
          url: "{{ route('admin.navigation.update', ['id' => $navigation->id ]) }}",
          data: $('#update-form').serialize(),
          dataType: 'json',
          type: 'POST',
          beforeSend: function() {
              $('#navigationModalUpdateBtn').attr('disabled',true);
              $('#update_navigation_modal_box .message_box').html('Loading...').removeClass('alert-success d-none').addClass('alert-danger');
          },
          error: function(jqXHR, exception) {
              $('#navigationModalUpdateBtn').attr('disabled',false);
              var msg = formatErrorMessage(jqXHR, exception);
              $('#update_navigation_modal_box .message_box').html(msg).removeClass('d-none');
          },
          success: function (data) {
            $('#navigationModalUpdateBtn').attr('disabled',false);
            $('#update_navigation_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $('#navigation-table').DataTable().ajax.reload(null, false);
            $('#update_navigation_modal_box .close').click();
          }
       });
   });
</script>
@endsection
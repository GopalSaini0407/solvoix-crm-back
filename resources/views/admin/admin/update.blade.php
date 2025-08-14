<div class="modal-content" id="update_admin_modal_box">
   <div class="modal-header">
      <h4 class="modal-title">Update</h4>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span></button>
   </div>
   <div class="modal-body">
      <div class="row">
         <div class="col-md-12">
            <p class="alert alert-block alert-danger message_box d-none alert-dismissible"></p>
            <form class="form-horizontal" id="update-form" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="name" class="control-label">Name<i class="has-error">*</i></label>
                <input type="text" class="form-control" name="name" value="{{ $admin->name }}">
              </div>
              <div class="form-group">
                <label for="email" class="control-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ $admin->email }}">
              </div>
              <div class="form-group">
                <label for="mobile" class="control-label">Mobile</label>
                <input type="text" class="form-control" name="mobile" value="{{ $admin->mobile }}">
              </div>
              <div class="form-group">
                <label for="role" class="control-label">Role</label>
                <select name="role" class="form-control">
                  @if(!blank($roles))
                    @foreach($roles as $role)
                      <option value="{{$role->id}}"{{ $role->id == $admin->role_id ? "selected" : "" }}>{{$role->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
              <div class="form-group clearfix">
                  <label for="status" class="control-label">Status<i class="has-error">*</i></label>
                    @php $status_array = [0=>'In-Active',1=>'Active']; @endphp
                    @foreach($status_array as $key => $status)
                      <div class="icheck-primary d-inline">
                          <input id="radioPrimary{{ $key+1 }}" type="radio" name="status" {{ $key == $admin->status ? "checked" : "" }} value="{{ $key }}">
                          <label for="radioPrimary{{ $key+1 }}"> {{ $status }}</label>
                      </div>
                    @endforeach
              </div>
              <div class="form-group">
                <label for="profile_image" class="control-label">Profile Image</label>
                <div class="col-sm-8">
                    <input type="file" name="profile_image">
                </div>
              </div>
              @if(MyHelper::hasAccess("admin/admin/update") === true)
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-8">
                  <button type="button" class="btn btn-primary" id="adminModalUpdateBtn">Update</button>
                  <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Close</button>
                </div>
              </div>
              @endif
            </form>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  $("#update_admin_modal_box").on('click','#adminModalUpdateBtn',function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('admin.admin.update',['id'=>$admin->id]) }}",
        data:new FormData($('#update-form')[0]),
        processData: false,
        contentType: false,
        dataType: 'json',
        type: 'POST',
        beforeSend: function() {
            $('#adminModalUpdateBtn').attr('disabled',true);
            $('#update_admin_modal_box .message_box').html('Loading! Please wait..').removeClass('alert-success d-none').addClass('alert-danger');
        },
        error: function(jqXHR, exception) {
            $('#adminModalUpdateBtn').attr('disabled',false);
            var msg = formatErrorMessage(jqXHR, exception);
            $('#update_admin_modal_box .message_box').html(msg).removeClass('d-none');
        },
        success: function (data) {
            $('#adminModalUpdateBtn').attr('disabled',false);
            $('#update_admin_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $(`#admin-table`).DataTable().ajax.reload(null, false);
            $('#update_admin_modal_box .close').click();
        }
    });
  });
</script>

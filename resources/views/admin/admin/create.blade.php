<div class="modal-content" id="new_admin_modal_box">
   <div class="modal-header">
      <h4 class="modal-title">Create</h4>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span></button>
   </div>
   <div class="modal-body">
      <div class="row">
         <div class="col-md-12">
            <p class="alert alert-block alert-danger message_box d-none alert-dismissible"></p>
            <form class="form-horizontal" id="create-form" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="name" class="control-label">Name<i class="has-error">*</i></label>
                <input type="text" class="form-control" name="name" placeholder1="name" value="">
              </div>
              <div class="form-group">
                <label for="email" class="control-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder1="email" value="">
              </div>
              <div class="form-group">
                <label for="mobile" class="control-label">Mobile</label>
                <input type="text" class="form-control" name="mobile" placeholder1="mobile" value="">
              </div>
              <div class="form-group">
                <label for="role" class="control-label">Role</label>
                <select name="role" class="form-control">
                  @if(!blank($roles))
                    @foreach($roles as $role)
                      <option value="{{$role->id}}">{{$role->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
              <div class="form-group">
                <label for="password" class="control-label">Password<i class="has-error">*</i></label>
                <input type="password" class="form-control" name="password" placeholder1="password" value="">
              </div>
              <div class="form-group clearfix">
                  <label for="status" class="control-label">Status<i class="has-error">*</i></label>
                    @php $status_array = [0=>'In-Active',1=>'Active']; @endphp
                    @foreach($status_array as $key => $status)
                      <div class="icheck-primary d-inline">
                          <input id="radioPrimary{{ $key+1 }}" type="radio" name="status" {{ $key == 1 ? "checked" : "" }} value="{{ $key }}">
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
              @if(MyHelper::hasAccess("admin/admin/create") === true)
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-8">
                  <button type="button" class="btn btn-primary" id="adminModalNewBtn">Create Admin</button>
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
  $("#new_admin_modal_box").on('click','#adminModalNewBtn',function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('admin.admin.create') }}",
        data:new FormData($('#create-form')[0]),
        processData: false,
        contentType: false,
        dataType: 'json',
        type: 'POST',
        beforeSend: function() {
            $('#adminModalNewBtn').attr('disabled',true);
            $('#new_admin_modal_box .message_box').html('Loading! Please wait..').removeClass('alert-success d-none').addClass('alert-danger');
        },
        error: function(jqXHR, exception) {
            $('#adminModalNewBtn').attr('disabled',false);
            var msg = formatErrorMessage(jqXHR, exception);
            $('#new_admin_modal_box .message_box').html(msg).removeClass('d-none');
        },
        success: function (data) {
            $('#adminModalNewBtn').attr('disabled',false);
            $('#new_admin_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $(`#admin-table`).DataTable().ajax.reload(null, false);
            $('#new_admin_modal_box .close').click();
        }
    });
  });
</script>

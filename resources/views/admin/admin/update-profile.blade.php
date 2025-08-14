<div class="modal-content" id="update_admin_modal_box">
   <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">{{ MyHelpers::admin_trans('update_admin') }}</h4>
   </div>
   <div class="modal-body">
      <div class="row">
         <div class="col-md-12">
            <p class="alert alert-block alert-danger message_box hide alert-dismissible"></p>
            <form class="form-horizontal" id="update-admin-modal-form" enctype="multipart/form-data">
              <div class="form-group">
                <label for="account_code" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('account_code') }}<i class="has-error">*</i></label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" disabled="disabled" name="account_code" placeholder1="{{ MyHelpers::admin_trans('account_code') }}" value="{{ $admin->account_code }}">
                </div>
              </div>
              <div class="form-group">
                  <label for="admin_name" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('admin_name') }}<i class="has-error">*</i></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" name="admin_name" placeholder1="{{ MyHelpers::admin_trans('admin_name') }}" value="{{ $admin->name }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="admin_email" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('admin_email') }}</label>
                  <div class="col-sm-8">
                    <input type="email" class="form-control" name="admin_email" placeholder1="{{ MyHelpers::admin_trans('admin_email') }}" value="{{ $admin->email }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="username" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('username') }}<i class="has-error">*</i></label>
                  <div class="col-sm-8">
                    <input type="username" class="form-control" name="username" placeholder1="{{ MyHelpers::admin_trans('username') }}" value="{{ $admin->username }}">
                  </div>
                </div>
                <div class="form-group">
                  <label for="profile_image" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('profile_image') }}</label>
                  <div class="col-sm-8">
                      @if($admin->profile_image)
                        <img alt="" src="{{ $admin->profile_image }}" width="60" height="60" style="float:left;"/>
                      @endif
                      <input type="file" name="profile_image">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-8">
                    <button type="button" class="btn btn-danger" id="adminModalUpdateBtn">{{ MyHelpers::admin_trans('update_profile') }}</button>
                      <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">{{ MyHelpers::admin_trans('close') }}</button>
                  </div>
                </div>
            </form>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
    $("#update_admin_modal_box").on('click','#adminModalUpdateBtn',function(e){
       e.preventDefault();
       var role_id = `{{$admin->role_id}}`;
       $.ajax({
            url: "{{ route('admin.admin.update.profile', ['id' => $admin->id]) }}",
            data:new FormData($('#update-admin-modal-form')[0]),
            processData: false,
            contentType: false,
            dataType: 'json',
            type: 'POST',
            beforeSend: function() {
                $('#adminModalUpdateBtn').attr('disabled',true);
                $('#update_admin_modal_box .message_box').html('{!! MyHelpers::admin_trans("loader") !!}').removeClass('alert-success hide').addClass('alert-danger');
            },
            error: function(jqXHR, exception) {
                $('#adminModalUpdateBtn').attr('disabled',false);
                var msg = formatErrorMessage(jqXHR, exception);
                $('#update_admin_modal_box .message_box').html(msg).removeClass('hide');
            },
            success: function (data) {
                $('#adminModalUpdateBtn').attr('disabled',false);
                $('#update_admin_modal_box .message_box').html(data.message).removeClass('hide alert-danger').addClass('alert-success');
                windowReload = true;
                $('#update_admin_modal_box .close').click();
            }
       });
   });
</script>
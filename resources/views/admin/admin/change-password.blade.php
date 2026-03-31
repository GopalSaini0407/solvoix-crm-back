<div class="modal-content" id="change_password_modal_box">
   <div class="modal-header">
      <h4 class="modal-title">Change Password</h4>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span></button>
   </div>
   <div class="modal-body">
      <div class="row">
         <div class="col-md-12">
            <p class="alert alert-block alert-danger message_box d-none alert-dismissible"></p>
            <form class="form-horizontal" id="changePass-form" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="name" class="control-label">Password<i class="has-error">*</i></label>
                <input type="password" class="form-control" name="password">
              </div>
              <div class="form-group">
                <label for="email" class="control-label">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation">
              </div>
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-8">
                  <button type="button" class="btn btn-primary" id="changePassModalBtn">Change Password</button>
                  <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Close</button>
                </div>
              </div>
            </form>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  $("#change_password_modal_box").on('click','#changePassModalBtn',function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('admin.admin.change-password',['id'=>$admin->id]) }}",
        data:new FormData($('#changePass-form')[0]),
        processData: false,
        contentType: false,
        dataType: 'json',
        type: 'POST',
        beforeSend: function() {
            $('#changePassModalBtn').attr('disabled',true);
            $('#change_password_modal_box .message_box').html('Loading! Please wait..').removeClass('alert-success d-none').addClass('alert-danger');
        },
        error: function(jqXHR, exception) {
            $('#changePassModalBtn').attr('disabled',false);
            var msg = formatErrorMessage(jqXHR, exception);
            $('#change_password_modal_box .message_box').html(msg).removeClass('d-none');
        },
        success: function (data) {
            $('#changePassModalBtn').attr('disabled',false);
            $('#change_password_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $('#change_password_modal_box .close').click();
        }
    });
  });
</script>

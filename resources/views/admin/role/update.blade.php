<div class="modal-content" id="update_role_modal_box">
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
                <input type="text" class="form-control" name="name" placeholder1="name" value="{{ $roles->name}}">
              </div>
              <div class="form-group clearfix">
                  <label for="status" class="control-label">Status<i class="has-error">*</i></label>
                    @php $status_array = [0=>'In-Active',1=>'Active']; @endphp
                    @foreach($status_array as $key => $status)
                      <div class="icheck-primary d-inline">
                          <input id="radioPrimary{{ $key+1 }}" type="radio" name="status" {{ $key == $roles->status ? "checked" : "" }} value="{{ $key }}">
                          <label for="radioPrimary{{ $key+1 }}"> {{ $status }}</label>
                      </div>
                    @endforeach
              </div>
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-8">
                  <button type="button" class="btn btn-primary" id="roleModalUpdateBtn">Update</button>
                  <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Close</button>
                </div>
              </div>
            </form>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  $("#update_role_modal_box").on('click','#roleModalUpdateBtn',function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('admin.role.update',['id'=>$roles->id]) }}",
        data:new FormData($('#update-form')[0]),
        processData: false,
        contentType: false,
        dataType: 'json',
        type: 'POST',
        beforeSend: function() {
            $('#roleModalUpdateBtn').attr('disabled',true);
            $('#update_role_modal_box .message_box').html('Loading! Please wait..').removeClass('alert-success d-none').addClass('alert-danger');
        },
        error: function(jqXHR, exception) {
            $('#roleModalUpdateBtn').attr('disabled',false);
            var msg = formatErrorMessage(jqXHR, exception);
            $('#update_role_modal_box .message_box').html(msg).removeClass('d-none');
        },
        success: function (data) {
            $('#roleModalUpdateBtn').attr('disabled',false);
            $('#update_role_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $(`#roles-table`).DataTable().ajax.reload(null, false);
            $('#update_role_modal_box .close').click();
        }
    });
  });
</script>

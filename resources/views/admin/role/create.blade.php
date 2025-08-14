<div class="modal-content" id="new_role_modal_box">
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
                <div class="col-sm-offset-3 col-sm-8">
                  <button type="button" class="btn btn-primary" id="roleModalNewBtn">Create</button>
                  <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Close</button>
                </div>
              </div>
            </form>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  $("#new_role_modal_box").on('click','#roleModalNewBtn',function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('admin.role.create') }}",
        data:new FormData($('#create-form')[0]),
        processData: false,
        contentType: false,
        dataType: 'json',
        type: 'POST',
        beforeSend: function() {
            $('#roleModalNewBtn').attr('disabled',true);
            $('#new_role_modal_box .message_box').html('Loading! Please wait..').removeClass('alert-success d-none').addClass('alert-danger');
        },
        error: function(jqXHR, exception) {
            $('#roleModalNewBtn').attr('disabled',false);
            var msg = formatErrorMessage(jqXHR, exception);
            $('#new_role_modal_box .message_box').html(msg).removeClass('d-none');
        },
        success: function (data) {
            $('#roleModalNewBtn').attr('disabled',false);
            $('#new_role_modal_box .message_box').html(data.message).removeClass('d-none alert-danger').addClass('alert-success');
            $(`#roles-table`).DataTable().ajax.reload(null, false);
            $('#new_role_modal_box .close').click();
        }
    });
  });
</script>

<div class="modal-content" id="upload_admin_modal_box">
   <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">{{ MyHelpers::admin_trans('import_excel') }}</h4>
   </div>
   <form class="form-horizontal" id="upload-admin-modal-form" enctype="multipart/form-data">
   <div class="modal-body">
      <div class="row">
         <div class="col-md-12">
            <p class="alert alert-block alert-danger message_box hide alert-dismissible"></p>
               <div class="form-group">
                  <label for="import_excel" class="col-sm-3 control-label">{{ MyHelpers::admin_trans('excel_file') }}  <i class="has-error">*</i></label>
                  <div class="col-sm-8">
                     <input type="file" name="import_excel" placeholder="{{ MyHelpers::admin_trans('excel_file') }}">
                  </div>
               </div>
               
         </div>
      </div>
   </div>
   <div class="modal-footer">
      @if(MyHelpers::hasAccess("admin/admin/import-excel") === true)
         <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
               <button type="button" class="btn btn-danger  pull-left" id="adminModalUploadBtn">{{ MyHelpers::admin_trans('import_excel') }}</button>
               <a target="_blank" href="{{ route('admin.admin.download.sample') }}" class="btn btn-danger  pull-left">{{ MyHelpers::admin_trans('download_sample') }}</a>
               <button data-dismiss="modal" aria-label="Close" class="btn btn-danger  pull-left">{{ MyHelpers::admin_trans('close') }}</button>
            </div>
         </div>
      @endif
   </div>
   </form>
</div>
<script type="text/javascript">
   $("#upload_admin_modal_box").on('click','#adminModalUploadBtn',function(e){
       e.preventDefault();
       $.ajax({
           url: "{{ route('admin.admin.import-excel') }}",
           data:new FormData($('#upload-admin-modal-form')[0]),
           processData: false,
           contentType: false,
           dataType: 'json',
           type: 'POST',
           beforeSend: function() {
               $('#adminModalUploadBtn').attr('disabled',true);
               $('#upload_admin_modal_box .message_box').html('{!! MyHelpers::admin_trans("loader") !!}').removeClass('alert-success hide').addClass('alert-danger');
           },
           error: function(jqXHR, exception) {
               $('#adminModalUploadBtn').attr('disabled',false);
               var msg = formatErrorMessage(jqXHR, exception);
               $('#upload_admin_modal_box .message_box').html(msg).removeClass('hide');
           },
           success: function (data) {
				$('#adminModalUploadBtn').attr('disabled',false);
				$('#upload_admin_modal_box .message_box').html(data.message).removeClass('hide alert-danger').addClass('alert-success');
				$('.dataTable').DataTable().ajax.reload(null, false);
				$('#upload_admin_modal_box .close').click();
           },
           complete: function() {
               $("[name=import_excel]").val(null);
           }
       });
   });
</script>
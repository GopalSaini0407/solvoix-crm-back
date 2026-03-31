@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Profile</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Profile</li>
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
                <div class="col-xl-12">
                    <div class="card border">
                        <form id="profileFrm">
                            @csrf
                            <input type="hidden" name="is_file_removed" value="0">

                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Profile Details</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <input type="file" id="input-file-now" name="profile_image" class="dropify" data-default-file="{{ $admin->profile_image ? url("public/uploads/profile-images/{$admin->profile_image}") : '' }}" />
                                            <small class="text-muted"><b>Example::</b> image size - 250x250.</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">Name :</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $admin->name }}" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label">Email :</label>
                                                    <input type="text" class="form-control" value="{{ $admin->email }}" disabled />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="mobile" class="form-label">Mobile Number <sup class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="mobile" name="mobile" class="form-control" placeholder="Enter Mobile Number" value="{{ $admin->mobile }}" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="role" class="form-label">Role <sup class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="role" class="form-control" value="{{ $admin->role }}" disabled />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button id="updateBtn" type="button" class="btn btn-success waves-effect waves-light">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="{{ asset('public/backend/plugins/dropify/dropify.min.css') }}">
<script src="{{ asset('public/backend/plugins/dropify/dropify.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $('.dropify').dropify().on('dropify.afterClear', function(event, element) {
                $(`[name="is_file_removed"]`).val('1');
            });

            $(document).on('click','#updateBtn', function(e) {
                e.preventDefault();
                const $btn = $(this);

                $.ajax({
                    dataType: 'json',
                    type: 'POST',
                    url: "{{ route('admin.profile') }}",
                    data: new FormData($('#profileFrm')[0]),
                    processData: false,
                    contentType: false,
                    beforeSend: () => {
                        $btn.attr('disabled', true);
                        showToastr();
                    },
                    error: (jqXHR, exception) => {
                        $btn.attr('disabled', false);
                        showToastr('error', formatErrorMessage(jqXHR, exception));
                    },
                    success: response => {
                        $btn.attr('disabled', false);
                        showToastr('success', response.message);
                    }
                });
            });
        });
    </script>
@endsection

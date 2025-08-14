@extends('admin.layouts.master') 
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Change Password</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">Change Password</li>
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
                        <form id="pswdFrm">
                            @csrf
                            <div class="card-header">
                                <h4 class="card-title mb-0">Change Password</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="current_password" class="form-label">Current Password <sup class="text-danger fs-5">*</sup> :</label>
                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" name="current_password" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">New Password <sup class="text-danger fs-5">*</sup> :</label>
                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" name="password" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label">Confirm Password <sup class="text-danger fs-5">*</sup> :</label>
                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" name="password_confirmation" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button id="pswdBtn" type="button" class="btn btn-success">Save Changes</button>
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
<script type="text/javascript">
    $(function() {
        $(document).on('click','#pswdBtn', function(e) {
            e.preventDefault();
            const $btn = $(this);

            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: "{{ route('admin.change.password') }}",
                data: $('#pswdFrm').serialize(),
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
                    $('#pswdFrm')[0].reset();
                }
            });
        });
    });
</script>
@endsection

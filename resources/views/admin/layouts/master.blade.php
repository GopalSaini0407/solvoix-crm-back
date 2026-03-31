<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME)')}}</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- IonIcons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- SweetAlert -->
    <link rel="stylesheet" href="{{ asset('public/backend/plugins/sweetalert2/sweetalert2.min.css') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend/plugins/toastr/toastr.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('public/backend/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/backend/dist/css/custom-style.css') }}">
</head>
<!--
`body` tag options:

  Apply one or more of the following classes to to the body tag
  to get the desired effect

  * sidebar-collapse
  * sidebar-mini
-->
<script type="text/javascript">
    // <!-- Http Errors -->
    const ajax_errors = {
        http_not_connected: "Not connected. Please verify your network connection.",
        request_forbidden: "Forbidden resource can not be accessed.",
        not_found_request: "Requested page not found. [404]",
        session_expire: "Session expired, please reload the page and try again.",
        service_unavailable: "Service unavailable.",
        parser_error: "Error.Parsing JSON Request failed.",
        request_timeout: "Request Time out",
        request_abort: "Request was aborted by the server."
    };

    function formatErrorMessage(jqXHR, exception) {
        if (jqXHR.status === 0) {
            return ajax_errors.http_not_connected;
        } else if (jqXHR.status == 400) {
            return ajax_errors.request_forbidden;
        } else if (jqXHR.status == 404) {
            return ajax_errors.not_found_request;
        } else if (jqXHR.status == 500) {
            return ajax_errors.session_expire;
        } else if (jqXHR.status == 503) {
            return ajax_errors.service_unavailable;
        } else if (exception === 'parsererror') {
            return ajax_errors.parser_error;
        } else if (exception === 'timeout') {
            return ajax_errors.request_timeout;
        } else if (exception === 'abort') {
            return ajax_errors.request_abort;
        } else {
            try {
                return jqXHR.responseJSON.message;
            } catch (e) {
                return 'Uncaught Error.\n' + jqXHR.responseText;
            }
        }
    }
</script>
@yield('styles')
<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <!-- Navbar -->
      @include('admin.includes.header')
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    @include('admin.includes.navigation')


    <!-- Content Wrapper. Contains page content -->
    @yield('content')
     <!-- /.content-wrapper -->

    @include('admin.includes.footer')
  </div>
<!-- ./wrapper -->
<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
        <!-- /.modal-content -->
        <div class="modal-content"></div>
    </div>
    <!-- /.modal-dialog -->
</div>
  <!-- /.modal -->

<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
        <!-- /.modal-content -->
        <div class="modal-content"></div>
    </div>
    <!-- /.modal-dialog -->
</div>
  <!-- /.modal -->

<div class="modal fade" id="modal-xl">
    <div class="modal-dialog modal-xl">
        <!-- /.modal-content -->
        <div class="modal-content"></div>
    </div>
    <!-- /.modal-dialog -->
</div>
  <!-- /.modal -->

<!-- <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Large Modal</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>One fine body&hellip;</p>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div> -->
<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script type="text/javascript">
    var windowReload = false;
</script>
<script src="{{ asset('public/backend/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('public/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('public/backend/plugins/select2/js/select2.full.min.js') }}"></script>

<!-- Bootstrap Switch -->
<script src="{{ asset('public/backend/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{ asset('public/backend/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('public/backend/dist/js/adminlte.js') }}"></script>
<script src="{{ asset('public/backend/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('public/backend/plugins/toastr/toastr.min.js') }}"></script>

@yield('scripts')
<script>
    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

    $('#modal-default').on('hidden.bs.modal', function(e){
        $(this).removeData();
        $(this).find('.modal-content').empty();
    });
    $('#modal-default').on('show.bs.modal', function (e) {});

    $('#modal-lg').on('hidden.bs.modal', function(e){
        $(this).removeData();
        $(this).find('.modal-content').empty();
    });
    $('#modal-lg').on('show.bs.modal', function (e) {});
    
    $('#modal-xl').on('hidden.bs.modal', function(e){
        $(this).removeData();
        $(this).find('.modal-content').empty();
    });

    $('#modal-xl').on('show.bs.modal', function (e) {});

    $(document).on('click', 'a[data-toggle="modal"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        
        const url = $(this).attr('href');
        const target = $(this).data('target');
        
        $(target).find('.modal-content').load(url);

    });

    function showDeleteAlert(confirm_btn = 'Yes, Delete It!')
    {
        return new Promise(function (resolve, reject) {
            new swal({
                icon: "warning",
                dangerMode: true,
                title: 'Are you sure to Delete it?',
                buttons: ['Cancel', confirm_btn],
            })
                .then(success => {
                    if(success) {
                        resolve(success);
                    }
                })
                .catch(error => reject(error));
        });
    }

    function showAlert(title = '')
    {
        return new Promise(function (resolve, reject) {
            swal({
                icon: "warning",
                title,
                buttons: ['Close', 'Okay'],
            })
                .then(success => {
                    if(success) {
                        resolve(success);
                    }
                })
                .catch(error => reject(error));
        });
    }

    function showToastr(type = 'info', content = '<i class="fa fa-spinner fa-pulse"></i> Please wait...', title = '') {
                // type: warning, success, error, success

        const options = {
            closeButton: (type == 'info' ? false : true),
            progressBar: (type == 'info' ? false : true),
            newestOnTop: false,
            preventDuplicates: true,
            tapToDismiss: false,
            showDuration: 0,
            hideDuration: 300,
            timeOut: (type == 'info' ? 0 : 5000),
            extendedTimeOut: 5000,
            showEasing: "swing",
            hideEasing: "linear",
            showMethod: "fadeIn",
            hideMethod: "fadeOut",
            positionClass: "toast-top-right",
            onclick: null,
            debug: false,
        };

        // toastr.clear();
        toastr.remove();

        eval(`toastr.${type}(content, title, options)`);
    }
    /*$.extend( true, $.fn.dataTable.defaults, {
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true,
        stateSave: true,
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv', 
                className: 'btn btn-sm btn-primary',
                text: function ( dt, button, config ) {
                    return dt.i18n('buttons.csv', '<i class="fa fa-file-o fa-fw"></i> CSV');
                }
            },
            {
                extend: 'excel', 
                className: 'btn btn-sm btn-primary',
                text: function ( dt, button, config ) {
                    return dt.i18n('buttons.csv', '<i class="fa fa-file-excel-o fa-fw"></i> Excel');
                }
            }
        ]
    });*/
    
    function reloadTable(table) {
        $(`#${table}`).DataTable().ajax.reload();
    }
</script>
</body>
</html>
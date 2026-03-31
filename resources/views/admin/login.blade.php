<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{env('APP_NAME')}}</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('public/backend/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('public/backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('public/backend/dist/css/adminlte.min.css') }}">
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
<style>
  body {
    background: url("{{ asset('public/backend/dist/img/login-bg.jpg') }}") no-repeat center center fixed;
    background-size: cover;
  }

  .login-box {
    width: 500px;
    margin: 60px auto;
  }

  .card {
    background-color: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    padding: 25px;
  }

  .form-control {
    border-radius: 8px;
  }

  .btn-primary {
    border-radius: 8px;
    padding: 10px;
    font-weight: bold;
  }

.text-center a {
    color: #007bff;
  }

.text-center a:hover {
    text-decoration: underline;
  }
</style>
</head>
<body class="hold-transition login-page login">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-header text-center">
      <a href="{{ route('admin.login.index')}}" class="h1"><img src="{{ asset('public/backend/dist/img/login-logo.png')}}" alt=""></a>
    </div>
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>
      <div class="alert message_box d-none"></div>
      <form id="loginFrm">
        @csrf
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- /.col -->
          <div class="col-12 mb-1">
            <div class="icheck-primary">
              <input type="checkbox" name="remember_me" id="remember" value="1">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-12 mb-2">
            <button type="submit" id="loginBtn" class="btn btn-primary btn-block">Sign In</button>
          </div>
        </div>
      </form>
      <p class="mb-1">
        <a href="{{route('admin.forgot.password.index')}}">Forgot Password?</a>
      </p>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{asset('public/backend/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('public/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{asset('public/backend/dist/js/adminlte.min.js') }}"></script>
<script>
  $(document).on('click','#loginBtn', function(e){
      e.preventDefault();

      $.ajax({
          url: "{{ route('admin.login')}}",
          data:$('#loginFrm').serialize(),
          dataType : 'json',
          type: 'POST',
          beforeSend: function() 
          {
            $('.message_box').html('').addClass('d-none');
            $('#loginBtn').html('Checking ...').removeClass('btn-primary').addClass('btn-danger').attr('disabled', true);
          },
          error: function(jqXHR, exception) {
                $('.message_box').html(formatErrorMessage(jqXHR, exception)).removeClass('alert-info d-none').addClass('alert-danger');
                $('#loginBtn').html('Sign In').removeClass('btn-danger').addClass('btn-primary').attr('disabled',false);
            },
          success: function (data)
          {
            if(data.redirect_url != "")
             {
                $('#loginBtn').html('Redirecting...').removeClass('btn-danger').addClass('btn-success');
                window.location.replace("{{ route('admin.dashboard')}}");
            }
            else
            {
              $('#loginBtn').html('Login').removeClass('btn-danger').addClass('btn-primary').attr('disabled', false);
              $('.message_box').html(data.message).removeClass('d-none');
            }
          }
        });
  });

</script>
</body>
</html>

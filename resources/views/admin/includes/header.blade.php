<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- User Dropdown Menu -->
      <li class="nav-item d-none d-sm-inline-block dropdown">
        <div class="user-panel d-flex mr-3" data-toggle="dropdown" href="#" aria-expanded="false">
          <div class="image">
            @php $userImage = blank(auth('admin')->user()->profile_image)?'no-image.png':auth('admin')->user()->profile_image; @endphp
             <img src="{{ asset('public/uploads/profile-images')}}/{{ $userImage}}" class="img-circle elevation-2" alt="Profile Image">
          </div>
          <div class="info">
             <a href="javascript:void(0);" class="d-block">{{auth('admin')->user()->name}}</a>
          </div>
        </div>
         <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 0px;">
            <a href="{{ route('admin.change.password.index')}}" class="dropdown-item">
               <!-- Message Start -->
               <div class="media">
                  <div class="media-body">
                     <h3 class="dropdown-item-title">
                        <i class="fas fa-key mr-2 text-primary"></i> Change Password
                     </h3>
                  </div>
               </div>
               <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.profile.index')}}" class="dropdown-item">
               <!-- Update Profile -->
               <div class="media">
                  <div class="media-body">
                     <h3 class="dropdown-item-title">
                        <i class="fas fa-user-edit mr-2 text-success"></i> Update Profile
                     </h3>
                  </div>
               </div>
               <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.logout')}}" class="dropdown-item">
               <!-- Logout -->
               <div class="media">
                  <div class="media-body">
                     <h3 class="dropdown-item-title">
                        <i class="fas fa-sign-out-alt mr-2 text-danger"></i> Logout
                     </h3>
                  </div>
               </div>
               <!-- Message End -->
            </a>
      </li>
    </ul>
  </nav>
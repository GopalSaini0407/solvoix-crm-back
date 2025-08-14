<aside class="main-sidebar sidebar-dark-primary elevation-4">
<!-- Brand Logo -->
    <a href="javascript:void(0);" class="brand-link">
      <img src="{{ asset('public/backend/dist/img/logo.png')}}" alt="{{ env('APP_NAME')}}" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">{{ env('APP_NAME')}}</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            @if(!Session::get('navigations'))
            {{ \MyHelper::navigationMenuListing() }}
            @endif
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @if(Session::get('navigations') && count(Session::get('navigations')))
                @foreach(Session::get('navigations') as $key => $value)
                    @if(isset($value["children"]) && count($value["children"]))
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                {{ $value['name'] }} 
                                <i class="fas fa-angle-left right"></i>
                            </a>
                            @if(isset($value["children"]) && count($value["children"]))
                            <ul class="nav nav-treeview">
                                @foreach($value["children"] as $row)
                                    <li class="nav-item {{ request()->is($row['action_path']) ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ URL::to($row['action_path']) }}">{{ $row['name'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                            @endif
                        </li>
                    @else 
                        <li class='nav-item {{ request()->is("{$value["action_path"]}*") ? "active" : "" }}'>
                            <a class="nav-link" href="{{ URL::to($value['action_path']) }}">{{ $value['name'] }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
<!-- /.sidebar -->
</aside>
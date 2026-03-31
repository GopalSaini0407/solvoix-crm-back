@extends('admin.layouts.master')
@section('title') {{ MyHelpers::admin_trans('view_detail') }} @endsection
@section('content')
  <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>{{ MyHelpers::admin_trans('view_detail') }}</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> {{ MyHelpers::admin_trans('dashboard') }}</a></li>
            <li><a href="{{ route('admin.admin.index') }}"> {{ MyHelpers::admin_trans('all_admin') }} </a></li>
            <li class="active">{{ MyHelpers::admin_trans('view_detail') }}</li>
        </ol>
    </section>
    <!-- Main content -->
    <section class="content">
        <p>
        @if(MyHelpers::hasAccess("admin/admin/update") === true)
            <a class="btn btn-danger" href="{{ route('admin.admin.update', ['id' => $admin->id ]) }}" data-target="#remote_model" data-toggle="modal">{{ MyHelpers::admin_trans('update') }}</a>
        @endif
        @if(MyHelpers::hasAccess("admin/admin/delete") === true)
            @if(@Auth::guard('admin')->user()->id != $admin->id) 
                <a class="btn btn-danger delete_record" data-redirect="{{ route('admin.admin.index') }}" href="{{ route('admin.admin.delete', ['id' => $admin->id ]) }}">{{ MyHelpers::admin_trans('delete') }}</a>
            @endif
        @endif
        @if(MyHelpers::hasAccess("admin/admin/change-password") === true)
            <a class="btn btn-danger" href="{{ route('admin.admin.change-password', ['id' => $admin->id ]) }}" data-target="#remote_model" data-toggle="modal">{{ MyHelpers::admin_trans('change_password') }}</a>
        @endif
        @if(MyHelpers::hasAccess("admin/admin/permission") === true)
            @if($admin->role_id != config('app.excludeRoleId'))
                <a class="btn btn-danger" href="{{ route('admin.admin.permission', ['id' => $admin->id ]) }}">{{ MyHelpers::admin_trans('update_permission') }}</a>
            @endif
        @endif
        </p>
        <div class="row">
            <div class="col-md-12" id="detail-container">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#tab_basic" data-toggle="tab">{{ MyHelpers::admin_trans('account_info') }}</a>
                        </li>
                        @if(in_array($admin->role_id, [2, 4, 5, 6, 7, 8]))
                        <li >
                            <a href="#tab_load" data-toggle="tab" data-table="courier-table">{{ MyHelpers::admin_trans('view_load') }}</a>
                        </li>
                        @endif
                        @if(in_array($admin->role_id, [4, 5]))
                        <li >
                            <a href="#tab_pin_code" data-toggle="tab" data-table="pin_code-table">{{ MyHelpers::admin_trans('pin_codes') }}</a>
                        </li>
                        @endif
                        @if(in_array($admin->role_id, [6]))
                        <li >
                            <a href="#tab_meter_reading" data-toggle="tab" data-table="meter-reading-table">{{ MyHelpers::admin_trans('meter_reading') }}</a>
                        </li>
                        @endif
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_basic">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-striped table-bordered detail-view">
                                        <tbody>
                                            <tr>
                                                <th width="150">{{ MyHelpers::admin_trans('account_code') }}</th>
                                                <td>{{ $admin->account_code }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('account_access') }}</th>
                                                <td>{{ $admin->role_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('admin_name') }}</th>
                                                <td>{{ $admin->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('username') }}</th>
                                                <td>{{ $admin->username }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('email') }}</th>
                                                <td>{{ $admin->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('account_status') }}</th>
                                                <td>{{ @MyHelpers::admin_trans('account_status_array')[$admin->status] }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-striped table-bordered detail-view">
                                        <tbody>
                                            @if(in_array($admin->role_id, [5, 6]))
                                            <tr>
                                                <th width="150">{{ $admin->role_id == 5 ? MyHelpers::admin_trans('mother_hub_name') : MyHelpers::admin_trans('branch_code') }}</th>
                                                <td>{{ $admin->parent_account_code }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th width="150">{{ MyHelpers::admin_trans('mobile') }}</th>
                                                <td>{{ $admin->mobile }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('state_name') }}</th>
                                                <td>{{ $admin->state_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('city_name') }}</th>
                                                <td>{{ $admin->city_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('account_created_at') }}</th>
                                                <td>{{ MyHelpers::format_timestamp($admin->created_at, 'd M, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ MyHelpers::admin_trans('profile_image') }}</th>
                                                <td>@if($admin->profile_image)
                                                    <img src="{{ $admin->profile_image }}" width="60"/>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @if(in_array($admin->role_id, [2, 4, 5, 6, 7, 8]))
                        <div class="tab-pane" id="tab_load">
                            <table class="table table-striped table-bordered table-hover dataTable" style="width:100%;white-space:nowrap;" id="courier-table">
                                <thead>
                                    <tr>
                                        <th>{{ MyHelpers::admin_trans('action') }}</th>
                                        <th>{{ MyHelpers::admin_trans('date') }}</th>
                                        <th>{{ MyHelpers::admin_trans('docket_no') }}</th>
                                        <th>{{ MyHelpers::admin_trans('challan_no') }}</th>
                                        <th>{{ MyHelpers::admin_trans('reverse_challan_no') }}</th>
                                        <th>{{ MyHelpers::admin_trans('client_code') }}</th>
                                        <th>{{ MyHelpers::admin_trans('client_type') }}</th>
                                        <th>{{ MyHelpers::admin_trans('movement_type') }}</th>
                                        <th>{{ MyHelpers::admin_trans('pickup_date') }}</th>
                                        <th>{{ MyHelpers::admin_trans('delivery_slab') }}</th>
                                        <th>{{ MyHelpers::admin_trans('shipment_status') }}</th>
                                        <th>{{ MyHelpers::admin_trans('delivery_date') }}</th>
                                        <th>{{ MyHelpers::admin_trans('scanned_at') }}</th>
                                        <th>{{ MyHelpers::admin_trans('reverse_scanned_at') }}</th>
                                        <th>{{ MyHelpers::admin_trans('received_at') }}</th>
                                        <th>{{ MyHelpers::admin_trans('pod_status') }}</th>
                                        <th>{{ MyHelpers::admin_trans('closure_status') }}</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        @endif
                        @if(in_array($admin->role_id, [4, 5]))
                        <div class="tab-pane" id="tab_pin_code">
                            <table class="table table-striped table-bordered table-hover dataTable" style="width:100%;white-space:nowrap;" id="pin_code-table">
                                <thead>
                                    <tr>
                                        <th>{{ MyHelpers::admin_trans('registered_on') }}</th>
                                        <th>{{ MyHelpers::admin_trans('pin_code') }}</th>
                                        @if($admin->role_id != 4)
                                        <th>{{ MyHelpers::admin_trans('mother_hub_code') }}</th>
                                        @endif
                                        @if($admin->role_id != 5)
                                        <th>{{ MyHelpers::admin_trans('branch_name') }}</th>
                                        @endif
                                        <th>{{ MyHelpers::admin_trans('delivery_sla') }}</th>
                                        <th>{{ MyHelpers::admin_trans('delivery_tat') }}</th>
                                        <th>{{ MyHelpers::admin_trans('action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        @endif
                        @if(in_array($admin->role_id, [6]))
                        <div class="tab-pane" id="tab_meter_reading">
                            <table class="table table-striped table-bordered table-hover dataTable" style="width:100%;white-space:nowrap;" id="meter-reading-table">
                                <thead>
                                    <tr>
                                        <th>{{ MyHelpers::admin_trans('starting_unit_uploaded_at') }}</th>
                                        <th>{{ MyHelpers::admin_trans('starting_units') }}</th>
                                        <th>{{ MyHelpers::admin_trans('end_unit_uploaded_at') }}</th>
                                        <th>{{ MyHelpers::admin_trans('end_units') }}</th>
                                        <th>{{ MyHelpers::admin_trans('total_units') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- /.box -->
            </div>
            <!-- ./col -->
        </div>
  </section>
    <!-- /.content -->
@endsection

@section('scripts')
<script type="text/javascript">
    @if(in_array($admin->role_id, [2, 4, 5, 6, 7, 8]))
        $('#courier-table').DataTable({
            deferLoading: 0,
            dom: 'lfrtip',
            ajax: {
                type: 'GET',
                url: '{{ route("admin.courier.listings") }}',
                data: function (params) {
                    params.admin_id = "{{ $admin->id }}";
                    params.role_id = "{{ $admin->role_id }}";
                }
            },
            columns : [
                {
                    "mRender": function (data, type, row) 
                    {
                        var html = '';
                        @if(MyHelpers::hasAccess("admin/courier/view") === true)
                            html  += `<a target="_blank" href="{{ URL::to("admin/courier/view") }}/${row.id}"><i class="fa fa-eye fa-fw"></i></a>`;
                        @endif
                        if(row.shipment_status_id != 5) {
                            @if(MyHelpers::hasAccess("admin/courier/update") === true)
                                html  += `<a href="{{ URL::to("admin/courier/update") }}/${row.id}" data-target="#lg_remote_model" data-toggle="modal"><i class="fa fa-edit fa-fw"></i></a>`;
                            @endif
                        }
                        if(row.pod_status == 'Pending') {
                            @if(MyHelpers::hasAccess("admin/courier/upload-pod") === true)
                                html  += `<a href="{{ URL::to("admin/courier/upload-pod") }}/${row.id}" data-target="#remote_model" data-toggle="modal"><i class="fa fa-upload fa-fw"></i></a>`;
                            @endif
                        }
                        @if(MyHelpers::hasAccess("admin/courier/docket/format") === true)
                            html  += `<a title="Download DOCKET" href="{{ URL::to("admin/courier/docket/format") }}/${row.id}" ><i class="fa fa-download fa-fw"></i></a>`;
                        @endif
                        @if(MyHelpers::hasAccess("admin/courier/delete") === true)
                            html  += `<a class="delete" data-table="#courier-table" href="{{ URL::to("admin/courier/delete") }}/${row.id}"><i class="fa fa-trash fa-fw"></i></a>`;
                        @endif
                        return html;
                    }, orderable: false
                },
                { class:'ltr_column', data : "created_at", name : "couriers.created_at", render: function(data, type, row){
                    return moment(data).format("DD MMM, YYYY");
                } },
                { data : "docket_no", name : "couriers.docket_no", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/courier/view") === true)
                        return `<a target="_blank" href="{{ URL::to("admin/courier/view") }}/${row.id}">${data}</a>`;
                    @else
                        return data;
                    @endif
                } },
                { data : "challan_no", name : "couriers.challan_no", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/challan/view") === true)
                        return data ? `<a target="_blank" href="{{ URL::to("admin/challan/view") }}/${row.challan_id}">${data}</a>` : '--';
                    @else
                        return data;
                    @endif
                } },
                { data : "reverse_challan_no", name : "couriers.reverse_challan_no", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/reverse/challan/view") === true)
                        return data ? `<a target="_blank" href="{{ URL::to("admin/reverse/challan/view") }}/${row.reverse_challan_id}">${data}</a>` : '--';
                    @else
                        return data;
                    @endif
                } },
                { data : "client_code", name : "couriers.client_code", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/client/view") === true)
                        return `<a target="_blank" href="{{ URL::to("admin/client/view") }}/${row.client_id}">${data}</a>`;
                    @else
                        return data;
                    @endif
                } },
                { data : "client_type", name : "couriers.client_type"},
                { data : "movement_type", name : "movement_types.movement_type" },
                { data : "pickup_date_time", name : "couriers.pickup_date_time", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY") : '';
                } },
                { data : "delivery_slab", name : "couriers.delivery_slab"},
                { data : "shipment_status", name : "shipment_statuses.shipment_status" },
                { data : "delivery_date_time", name : "couriers.delivery_date_time", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY") : '';
                } },
                { data : "scanned_at", name : "couriers.scanned_at", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY") : '--';
                } },
                { data : "reverse_scanned_at", name : "couriers.reverse_scanned_at", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY") : '--';
                } },
                { data : "received_at", name : "couriers.received_at", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY") : '--';
                } },
                { data : "string_pod_status", name : "couriers.pod_status"},
                { data : "string_closure_status", name : "couriers.closure_status"},
                
            ],
            "createdRow": function( row, data, dataIndex){
                $(row).css('color', data.graph_color);
            },
            // order : [[0, 'desc']]
        });
    @endif
    @if(in_array($admin->role_id, [4, 5]))
        $('#pin_code-table').DataTable({
            deferLoading: 0,
            ajax: {
                type: 'GET',
                url: '{{ route("admin.pin-code.listings") }}',
                data: function (params) {
                    params.admin_id = "{{ $admin->id }}";
                    params.role_id = "{{ $admin->role_id }}";
                }
            },
            columns : [
                { data : "created_at", name : "pin_codes.created_at", render: function(data, type, row){
                    return moment(data).format("DD MMM, YYYY");
                } },
                { data : "pin_code", "name" : "pin_codes.pin_code"},
                @if($admin->role_id != 4)
                { data : "hub_account_code", "name" : "hubs.account_code", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/admin/view") === true)
                        return data ? `<a target="_blank" href="{{ URL::to("admin/admin/view") }}/${row.hub_id}">${data}</a>` : '';
                    @else
                        return data;
                    @endif
                } },
                @endif
                @if($admin->role_id != 5)
                { data : "branch_account_code", "name" : "branches.account_code", render: function(data, type, row){
                    @if(MyHelpers::hasAccess("admin/admin/view") === true)
                        return data ? `<a target="_blank" href="{{ URL::to("admin/admin/view") }}/${row.branch_id}">${data}</a>` : '';
                    @else
                        return data;
                    @endif
                } },
                @endif
                { data : "delivery_sla", "name" : "pin_codes.delivery_sla"},
                { data : "delivery_tat", "name" : "pin_codes.delivery_tat"},
                {
                    "mRender": function (data, type, row) 
                    {
                        var html = '';
                        @if(MyHelpers::hasAccess("admin/pin-code/update") === true)
                            html  += `<a href="{{ URL::to("admin/pin-code/update") }}/${row.id}" data-target="#remote_model" data-toggle="modal"><i class="fa fa-edit fa-fw"></i></a>`;
                        @endif
                        @if(MyHelpers::hasAccess("admin/pin-code/delete") === true)
                            html  += `<a class="delete" data-table="#pin_code-table" href="{{ URL::to("admin/pin-code/delete") }}/${row.id}"><i class="fa fa-trash fa-fw"></i></a>`;
                        @endif
                        return html;
                    }, orderable: false
                }
	        ],
            order : [[0, 'desc']]
        });
    @endif
    @if(in_array($admin->role_id, [6]))
        $('#meter-reading-table').DataTable({
            deferLoading: 0,
            ajax: {
                type: 'GET',
                url: '{{ route("admin.meter-reading.listings", ["id" => $admin->id]) }}',
            },
            columns : [
                { data : "created_at", name : "running_meters.created_at", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY hh:mm A") : '--';
                } },
                // { data : "starting_unit_file", name : "running_meters.starting_unit_file"},
                { data : "starting_units", name : "running_meters.starting_units", render: function(data, type, row){
                    return data ? `${data} <a target="_blank" title="Download Meter Reading File" href="${row.starting_unit_file}" ><i class="fa fa-download fa-fw"></i></a>` : '--';
                } },
                { data : "end_updated_at", name : "running_meters.end_updated_at", render: function(data, type, row){
                    return data ? moment(data).format("DD MMM, YYYY hh:mm A") : '--';
                } },
                // { data : "end_unit_file", name : "running_meters.end_unit_file"},
                { data : "end_units", name : "running_meters.end_units", render: function(data, type, row){
                    return data ? `${data} <a target="_blank" title="Download Meter Reading File" href="${row.end_unit_file}" ><i class="fa fa-download fa-fw"></i></a>` : '--';
                } },
                { data : "total_units", name : "running_meters.total_units", render: function(data, type, row){
                    return data ? data : '--';
                } },
	        ],
            order : [[0, 'desc']]
        });
    @endif
</script>
@endsection
<body>
<div class="row">
    <div class="box box-warning">
        <div class="box-header with-border">
          <h3 class="box-title">Collapsable</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
            </button>
          </div>
          <!-- /.box-tools -->
        </div>
        <!-- /.box-header -->
        <div class="box-body" style="">
          <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-purple"><i class="fa fa-users"></i></span>
    
                <div class="info-box-content">
                  <span class="info-box-text" style="color:#333333"><b>Total Staffs</b></span>
                  <span class="info-box-number" style="color:#333333"><b>{{ $total_staffs }}</b></span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-orange"><i class="fa fa-user"></i></span>
    
                <div class="info-box-content">
                  <span class="info-box-text" style="color:#333333"><b>Active Staffs</b></span>
                  <span class="info-box-number" style="color:#333333"><b>{{ $active_staffs }}</b></span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
    
            <!-- fix for small devices only -->
            <div class="clearfix visible-sm-block"></div>
    
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-maroon"><i class="fa fa-money"></i></span>
    
                <div class="info-box-content">
                  <span class="info-box-text" style="color:#333333"><b>Today Works</b></span>
                  <span class="info-box-number" style="color:#333333"><b>{{ $total_works }}</b></span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-blue"><i class="fa fa-usd"></i></span>
    
                <div class="info-box-content">
                  <span class="info-box-text" style="color:#333333"><b>Today Workplaces</b></span>
                  <span class="info-box-number" style="color:#333333"><b>{{ $total_workplaces }}</b></span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
          </div>
          
          <div class="col-md-12">
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/create-works/create" target="_blank"  class="btn btn-app" style="width:100%">
                    <i class="fa fa-plus"></i> Create Work
                </a> 
            </div>
            <div class="col-md-2">
               <a class="btn btn-app" data-toggle="modal" data-target="#modal-search-work"  style="width:100%">
                    <i class="fa fa-search"></i> Search Work
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/works?status=1&status=2&status=3" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-spinner"></i> Ongoing Works
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/works?status=6&status=7" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-ban"></i> Cancelled Works
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/works?status=5" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-check"></i> Completed Works
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/works?booking_type=1" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-clock-o"></i> Instant Works 
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/works?booking_type=2" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-times-circle"></i> Scheduled Works
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/staffs?&online_status=1" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-user"></i> Online Staff
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/staffs?&online_status=0" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-user-times"></i> Offline Staffs
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/staffs" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-navicon"></i> All Staffs
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/workplaces?&status=1" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-search"></i> Search Workplace
                </a> 
            </div>
            <div class="col-md-2">
               <a href="{{ env('APP_URL')}}/admin/workplaces" target="_blank" class="btn btn-app" style="width:100%">
                    <i class="fa fa-users"></i> All Workplaces
                </a> 
            </div>
          </div>
        
        </div>
        <!-- /.box-body -->
      </div>
</div>
<iframe src="../dispatch_panel" width="100%" height="500" title="description"></iframe>
<div class="modal fade" id="modal-add-work">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h4 style="color:#000000;">Add Work</h4>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                  <label for="pickup_address">Pickup address</label>
                  <input type="text" autocomplete="on" runat="server" class="form-control" id="pickup_address" name="pickup_address" placeholder="Pickup Address">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleInputEmail1">Drop address</label>
                  <input type="text" class="form-control" id="drop_address" name="drop_address" placeholder="Drop address">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleInputEmail1">Workplace name</label>
                  <input type="text" class="form-control" id="workplace_name" name="workplace_name" placeholder="Workplace name">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleInputEmail1">Workplace phone number</label>
                  <input type="email" class="form-control" id="phone_number" name="phone_number" placeholder="Workplace phone number">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                  <label for="staff_id">Staff</label>
                  <input type="text" class="form-control" id="staff_id" name="staff_id" placeholder="Staff Name">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                  <label for="Rate">Rate</label>
                  <input type="text" readonly class="form-control" id="rate" name="rate" placeholder="0">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <button type="button" onclick="find_work()" class="btn btn-primary btn-block">Create Booking</button>
            </div>
        </div>
        
    </div>
    <div class="modal-footer justify-content-between">
      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      <button type="button" onclick="reset_find_work()" class="btn btn-default">Reset</button>
    </div>
  </div>
  <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<div class="modal fade" id="modal-search-work">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h4 style="color:#000000;">Search Work</h4>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="col-md-offset-3 col-md-3">
                    <input type="text" class="form-control" id="find_work_id" name="find_work_id" placeholder="Enter Work ID ..."> 
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="find_work()" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Search</button>
                </div>
                <div style="padding:30px;" />
            </div>
            <div id="load_find_work_data">
                <h4 style="color:#000"><center>Search your work here...</center></h4>
            </div>
        </div>
    </div>
    <div class="modal-footer justify-content-between">
      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      <button type="button" onclick="reset_find_work()" class="btn btn-default">Reset</button>
    </div>
  </div>
  <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<script>
    //Find work
    function find_work(){
        var work_id = $("#find_work_id").val();
        $.ajax({
            url: '/find_work',
            type: 'POST',
            data: {work_id : work_id, '_token': "{{ csrf_token() }}"},
            success: function(data) {
                
                $("#load_find_work_data").html(data);
            }       
        })
    }
    
    function reset_find_work(){
        $("#find_work_id").val("");
        $("#load_find_work_data").html('<h4 style="color:#000"><center>Search your work here...</center></h4>');
    }
    
    function open_tab(url) {
        window.open(url, '_blank').focus();
    }

</script>
</body>
   
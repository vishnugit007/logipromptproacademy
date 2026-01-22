@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
   	
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
       
		<div class="container">
    <a class="btn btn-success" href="javascript:void(0)" id="createNewStudent"> Register Student</a>
			<div class="card mt-5">
				<h3 class="card-header p-3">Students List</h3>
				<div class="card-body">
					<table class="table table-bordered data-table">
						<thead>
							<tr>
								<th>No</th>
								<th>First Name</th>
								<th>Last Name</th>
								<th>Phone</th>
								<th>Email</th>
								<th>Address</th>
								<th width="100px">Action</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
			</div>
		</div>
			   
			   
		<script type="text/javascript">
		  $(function () {
      
			/*------------------------------------------
			 --------------------------------------------
			 Pass Header Token
			 --------------------------------------------
			 --------------------------------------------*/ 
			$.ajaxSetup({
				  headers: {
					  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				  }
			});
			});
		  
		  
		  
//Register Student
    $('#createNewStudent').click(function () {
        //$('#saveBtn').val("create-student");
        $('#student_id').val('');
        $('#studentForm').trigger("reset");
        $('#modelHeading').html("Register Student");
        $('#ajaxModel').modal('show');
    });
</script>
       
		
		
    </div>
</div>
<!-- Modal popup-->
<div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>
            <div class="modal-body">
                <form id="studentForm" name="studentForm" class="form-horizontal">
                   <div class="alert alert-danger print-error-msg" style="display:none">

                <ul></ul>

            </div>
				   <input type="hidden" name="student_id" id="student_id">
                    <div class="form-group">
                        <label for="name" class="col-sm-2 control-label">First Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter First Name" value="" maxlength="50" required="">
                        </div>
                    </div>
					<div class="form-group">
                        <label for="name" class="col-sm-2 control-label">Last Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter Last Name" value="" maxlength="50" required="">
                        </div>
                    </div>
					<div class="form-group">
                        <label for="name" class="col-sm-2 control-label">Phone</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter Phone" value="" maxlength="50" required="">
                        </div>
                    </div>
					<div class="form-group">
                        <label for="name" class="col-sm-2 control-label">Email</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter Email" value="" maxlength="50" required="">
                        </div>
                    </div>
       
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Address</label>
                        <div class="col-sm-12">
                            <textarea id="address" name="address" required="" placeholder="Enter address" class="form-control"></textarea>
                        </div>
                    </div>
        
                    <div class="col-sm-offset-2 col-sm-10">
                     <button type="submit" class="btn btn-primary" id="saveBtn" value="create">Save changes
                     </button>
                    </div>
                </form>
            </div>
        </div>
        </div>
        </div>
<!-- Modal popup End-->
<script>
$(function () {
				
			var table = $('.data-table').DataTable({
				processing: true,
				serverSide: true,
				ajax: "{{ route('students') }}",
				columns: [
					{data: 'id', name: 'id'},
					{data: 'firstname', name: 'firstname'}, 
					{data: 'lastname', name: 'lastname'},
					{data: 'phone', name: 'phone'},
					{data: 'email', name: 'email'},
					{data: 'address', name: 'address'}, 
					{data: 'action', name: 'action', orderable: false, searchable: false},
				]
				
			});
				
		 
//Register Student Process
$('#saveBtn').click(function (e) {
        e.preventDefault();
        $(this).html('Sending..');
      
        $.ajax({
          data: $('#studentForm').serialize(),
          url: "{{ route('students-ajax-crud.store') }}",
          type: "POST",
          dataType: 'json',
          success: function (data) {
       
              
			  
			  if($.isEmptyObject(data.error)){


                    $('#studentForm').trigger("reset");
					  $('#ajaxModel').modal('hide');
					  table.draw();
					  $('#saveBtn').html('Save Changes');

						}else{

                    printErrorMsg(data.error);
					$('#saveBtn').html('Save Changes');
                }
           
          },
          error: function (data) {
              //printErrorMsg(data.error);
			  console.log('Error:', data);
              $('#saveBtn').html('Save Changes');
          }
      });
    });	
	
	$('body').on('click', '.editStudent', function () {
      var student_id = $(this).data('id');
      $.get("{{ route('students-ajax-crud.index') }}" +'/' + student_id +'/edit', function (data) {
          $('#modelHeading').html("Edit Student");
          $('#saveBtn').val("edit-user");
          $('#ajaxModel').modal('show');
          $('#student_id').val(data.id);
          $('#firstname').val(data.firstname);
          $('#lastname').val(data.lastname);
          $('#phone').val(data.phone);
          $('#email').val(data.email);
          $('#address').val(data.address);
      })
    });
	
	$('body').on('click', '.deleteStudent', function () {
     
        var student_id = $(this).data("id");
        confirm("Are You sure want to delete !");
        
        $.ajax({
            type: "DELETE",
            url: "{{ route('students-ajax-crud.store') }}"+'/'+student_id,
            success: function (data) {
                table.draw();
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });
    });
	
	 });
	 
	 function printErrorMsg (msg) {
        $(".print-error-msg").find("ul").html('');
        $(".print-error-msg").css('display','block');
        $.each( msg, function( key, value ) {
            $(".print-error-msg").find("ul").append('<li>'+value+'</li>');
        });
    }
</script>
@endsection
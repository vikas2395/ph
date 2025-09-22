<DOCTYPE! html>
<html>
	<head>
		<title>Core PHP crud with drag and drop</title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body class="container mt-5">
		<h2 class="mb-4">Add User</h2>
		<form id="userForm" enctype="multipart/form-data">
			<label for="name">Name:</label>
			<input type="text" name="name" id="name" class="form-control mb-2" placeholder="Enter name" />
			<label for="email">Email:</label>
			<input type="email" name="email" id="email" class="form-control mb-2" placeholder="Enter email" />
			<label for="password">Password:</label>
			<input type="password" name="password" id="password" class="form-control mb-2" placeholder="Enter Password" />
			<label for="file">File:</label>
			<input type="file" name="image" id="image" class="form-control mb-2" placeholder="Enter name" />
			<button type="submit" class="btn btn-primary" >Save</button>
		</form>
	</body>
	<hr>
	<h3>User List</h3>
	<table class="table table-bordered mt-3" id="userTable">
		<thead>
			<tr>
				<td>Sr No</td>
				<td>Name</td>
				<td>Email</td>
				<td>Image</td>
			</tr>
		</thead>
		<tbody id="sortable">
			
		</tbody>
	</table>
	<script>
		$(document).ready(function(){

			fetchUsers();
			$("#userForm").on("submit", function(e){
				e.preventDefault();

				let name = $("#name").val().trim();
				let email = $("#email").val().trim();
				let password = $("#password").val().trim();
				let image = $("#image").val();

				if(name === ""){
					alert("Please enter name");
					return false;
				}

				if(email === "" || !/^\S+@\S+\.\S+$/.test(email)){
					alert("Please enter email");
					return false;
				}


				if(password.length < 6){
					alert("password must be at least 6 characters long");
					return false;
				}

				if(image !== ""){
					let ext = image.split('.').pop().toLowerCase();
		            if($.inArray(ext, ['jpg','jpeg','png']) === -1){
		                alert("Only JPG, JPEG, PNG allowed");
		                return;
		            }
				}

				$.ajax({

					url:"insert.php",
					type:"POST",
					data: new FormData(this),
					processData: false,
					contentType: false,
					success : function(response){
						alert(response);
						$("#userForm")[0].reset();
						fetchUsers();
					}

				});
			});

			function fetchUsers(){

				$.ajax({
					url:"fetch.php",
					type:"GET",
					success: function(data){
						$("#sortable").html(data);


						$("#sortable").sortable({
							update: function(event, ui){
								var order = [];
								$("#sortable tr").each(function(index){
									order.push({id:$(this).data("id"), position:index+1});
								});

								$.ajax({
									url:"update_order.php",
									type:"POST",
									data:{order:order},
									success:function(msg){
										alert(msg);
									}
								});
							}
						});
					}
				});
			}
		});
	</script>
</html>

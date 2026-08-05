<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<div class="container mt-5">
    <h2 class="mb-4">Admin Page</h2>
    <p>Only users with <code>role = admin</code> can reach this page. Anyone else gets a 403.</p>

</div>
<div class="container mt-5">

    <h2 class="mb-4" id="form_title">User Registration</h2>

    <form id="user_form" method="POST" action="javascript:void(0);" enctype="multipart/form-data">

        <input type="hidden" name="id" id="user_id" value="">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" >
                <span class="text-danger" id="first_name_error"></span>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" >
                <span class="text-danger" id="last_name_error"></span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" >
                <span class="text-danger" id="email_error"></span>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="03XXXXXXXXX">
                <span class="text-danger" id="phone_error"></span>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
            <small class="text-muted" id="password_hint" style="display:none;">
                Leave blank to keep the current password.
            </small>
            <span class="text-danger" id="password_error"></span>
        </div>

        <label class="form-label">Hobbies</label>
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Programming">
                    <label class="form-check-label">Programming</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Design">
                    <label class="form-check-label">Design</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Reading">
                    <label class="form-check-label">Reading</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Gaming">
                    <label class="form-check-label">Gaming</label>
                </div>
            </div>
                 <span class="text-danger" id="hobbies_error"></span>
        </div>
   
       <div class="container mt-5 px-0">
            <h3>Image Upload with Preview</h3>
            <a id="preview_link">
            <img id="preview_image"
                 src="{{ asset('images/default.png') }}"
                 width="200"
                 height="200"
                 class="border rounded mb-3">
</a>
           
        <input type="file"
               id="image-upload"
               name="image"
               class="form-control"
               accept="image/*">
       
            <span class="text-danger d-block mt-2" id="image-error"></span>
        </div>
        <button id="submitBtn" type="submit" class="btn btn-primary">Save User</button>
        <button id="cancelBtn" type="button" class="btn btn-secondary" style="display:none;">Cancel Edit</button>
    </form>

    <hr class="my-5">

    <h3 class="mb-3">All Users</h3>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Hobbies</th>
                <th style="width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody id="table_body">
        </tbody>
    </table>
</div>

<script>
let currentImage = null;

$('#image-upload').change(function() {
    let file = this.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            $('#preview_image').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    }
});

function uploadImage(userId = null, oldImage = null) {
    return new Promise(function(resolve, reject) {
        let file = $('#image-upload')[0].files[0];
        console.log("Select", file);
        if (!file) {
            resolve(oldImage);
            return;
        }

        let formData = new FormData();
        formData.append('image', file);
        formData.append('first_name', $('#first_name').val());
        formData.append('last_name', $('#last_name').val());
        formData.append('email', $('#email').val());
if (userId) {
    formData.append('id', userId);
}

$.ajax({
    url: '/upload-image',
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
        console.log("Server", response);
        $('#preview_image').attr('src', '/storage/' + response.path);
        $('#preview_link').attr('href', '/storage/' + response.path);
        
        console.log("Saved", response.path);
        resolve(response.path);
    },
    error: function(xhr) {
        if (xhr.status == 422) {
            alert(xhr.responseJSON.message);
        }
        reject(xhr);
    }
});
    }); }


$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function() {
    loadUsers();
});

function loadUsers() {
    $.ajax({
        url: '/users',
        method: 'GET',
        success: function(response) {
            var users = response.data;
            var html = '';
            for (var i = 0; i < users.length; i++) {
                var user = users[i];
                html += '<tr>';
                html += '<td>' + user.id + '</td>';
                html += '<td>' + user.first_name + ' ' + user.last_name + '</td>';
                html += '<td>' + user.email + '</td>';
                 html += '<td>' + user.phone + '</td>';
                  html += '<td>' + user.hobbies + '</td>';
                if (user.image) {
                    html += '<td><a href="/storage/' + user.image + '" target="_blank">';
                    html += '<img src="/storage/' + user.image + '" width="50"></a></td>';
                } else {
                    html += '<td><a href="/storage/images/default.png" target="_blank">';
                    html += '<img src="/images/default.png" width="50"></a></td>';
                }
                
                html += '<td>';
                html += '<button class="btn edit_btn" data-id="' + user.id + '">Edit</button>';
                html += '<button class="btn delete_btn" data-id="' + user.id + '">Delete</button>';
                html += '</td>';
                html += '</tr>';
            }
            $('#table_body').html(html);
        }
    });
}


$('#user_form').submit(async function(e) {
    e.preventDefault();
        console.log("Form submitted");

    alert("Submit intercepted");
    $('.text-danger').html('');
    var hobbies = [];
    $('.hobby:checked').each(function() {
        hobbies.push($(this).val());
    });

    var id = $('#user_id').val();
let imagePath = await uploadImage(id, currentImage);
var formData = {
    'first_name': $('#first_name').val(),
    'last_name': $('#last_name').val(),
    'password': $('#password').val(),
     'email': $('#email').val(),
      'phone': $('#phone').val(),
    hobbies: hobbies,
    image: imagePath
};
var url = '/users';
var method = 'POST';
if (id) {
    url = '/users/' + id;
    method = 'PUT';
}

$.ajax({
    url: url,
    method: method,
    data: formData,
    success: function(response) {
        alert(response.message);
        if (response.data.image) {
            $('#preview_image').attr('src', '/storage/' + response.data.image + '?t=' + new Date().getTime());
        } else {
            $('#preview_image').attr('src', '/images/default.png');
        }
        resetForm();
        loadUsers();
    },
    error: function(xhr) {
        if (xhr.status === 422) {
            var errors = xhr.responseJSON.errors;
            console.log(xhr.responseJSON);
            if (errors.first_name) {
                $('#first_name_error').html(errors.first_name[0]);
            }


        if (errors.last_name) {
            $('#last_name_error').html(errors.last_name[0]);
        }

        if (errors.email) {
            $('#email_error').html(errors.email[0]);
        }

        if (errors.phone) {
            $('#phone_error').html(errors.phone[0]);
        }

        if (errors.password) {
            $('#password_error').html(errors.password[0]);
        }

        if (errors.hobbies) {
            $('#hobbies_error').html(errors.hobbies[0]);
        }
        else{
            alert('wrong fields');
        }
        }
}
    });
});


$(document).on('click', '.edit_btn', function() {
    var id = $(this).data('id');
    $.ajax({
        url: '/users/' + id,
        method: 'GET',
        success: function(response) {
            var user = response.data;
            currentImage = user.image;
            $('#user_id').val(user.id);
            $('#first_name').val(user.first_name);
            $('#last_name').val(user.last_name);
            $('#email').val(user.email).prop('readonly', true);
            $('#phone').val(user.phone);
            
            if (user.image) {
                $('#preview_image').attr('src', '/storage/' + user.image);
            }
            
            $('#password').val('');
            $('.hobby').prop('checked', false);
            
            var hobbies = user.hobbies ? user.hobbies.split(',') : [];
            for (var i = 0; i < hobbies.length; i++) {
                $('.hobby[value="' + hobbies[i] + '"]').prop('checked', true);
            }
            
            $('#form_title').text('Update');
            $('#submitBtn').text('Update');
            $('#cancelBtn').show();
        }
    });
});
$('#cancelBtn').click(function() {
    resetForm();
});

$(document).on('click', '.delete_btn', function() {
    var id = $(this).data('id');
    if (confirm('Delete user?')) {
        $.ajax({
            url: '/users/' + id,
            method: 'DELETE',
            success: function(response) {
                alert(response.message);
                loadUsers();
            }
        });
    }
});

function resetForm() {
    $('#user_form')[0].reset();
    $('#user_id').val('');
    $('.text-danger').html('');
    $('#form_title').text('Add');
    $('#submitBtn').text('Save');
    $('#cancelBtn').hide();
    currentImage = null;
    $('#preview_image').attr('src', '/images/default.png');
    $('#email').prop('readonly', false);
}


</script>
</body>
</html>


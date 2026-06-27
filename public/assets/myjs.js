$(document).on('click', '#viewMember', function () {

    var user_id = $(this).attr('data-id');

    var url = $(this).attr('data-url');

    $('#loader').show();  

    $('.pcoded-inner-content').addClass('blurred');  

    $.ajax({

        url: url,

        type: 'GET',

        dataType: 'html',

        success: function (data) {

            $('#memberModal').html(data);

            $('#myModal').modal('show');

        },

        error: function (xhr, status, error) {

            console.error('Error loading modal content:', error);

        },

        complete: function () {

            // Hide loader after request completes

            $('#loader').hide();

            $('.pcoded-inner-content').removeClass('blurred'); 

        }

    });

});





$(document).on('click','.idproof',function(){

    var url = $(this).attr('data-url');

    $.ajax({

        url:url, 

        type: 'GET', 

        dataType: 'json',

        success: function(data) {

            $('#idproofimage').attr('src','https://himrishtey.com/photos/idproof/'+data.id_proof);

            $('#member-title').text(data.full_name);

            $('#idproofmodal').modal('show');

        },

        error: function(xhr, status, error) {

            console.error('Error loading modal content:', error);

        }

    });

});



$(document).on('click', '#deleteMember', function () {
    var url = $(this).data('url'); 
    var row = $(this).closest('tr'); // get the table row
    if (!confirm("Are you sure you want to delete this member?")) {
        return;
    }
    $.ajax({
        url: url,
        type: 'GET', 
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
        },
        success: function (response) {
            alert("Member deleted successfully!"); 
            var table = $('#lang-dt').DataTable();
            table.row(row).remove().draw(false);
        },
        error: function (xhr) {
            alert("Error: " + xhr.responseJSON.error); 
            console.error('Error:', xhr.responseJSON.error);
        }
    });
});






$(document).on('click','#remarkMember',function(){

    var id = $(this).data('id');

    var url = $('#data_url').data('url');

    $.ajax({

        url:url +'/admin/idproof/'+id, 

        type: 'GET', 

        dataType: 'json',

        success: function(data) {

//             str = data.remarks

//             var array = str.split(',');

            $("#member_remark #my_member_id").val(data.id);

// 			$("#member_remark #remark1").val(array[0]);

// 			$("#member_remark #remark2").val(array[1]);

// 			$("#member_remark #remark3").val(array[2]);

// 			$("#member_remark #remark4").val(array[3]);

// 			$("#member_remark #remark5").val(array[4]);

            $('#remark_member').modal('show');

        },

        error: function(xhr, status, error) {

            console.error('Error loading modal content:', error);

        }

    });

});



$(document).on('click','#logs',function(){

    var url = $(this).attr('data-url');

    $.ajax({

        url:url, 

        type: 'GET', 

        dataType: 'html',

        success: function(data) {

            $('#memberModal').html(data);

            $('#myModal').modal('show');

        },

        error: function(xhr, status, error) {

            console.error('Error loading modal content:', error);

        }

    });

});



$(document).on('click', '#staff_contact_view', function() {

    var profile_id = $(this).attr('data-id');

    var staff = $(this).attr('data-staff');

    var full_name = $(this).attr('data-member');

    var url = $(this).attr('data-url');

    $.ajax({

        url: url,

        type: 'GET',

        data: {

            profile_id: profile_id,

            staff: staff,

            full_name: full_name,

        },

        success: function(response) {

            console.log(response);

            // alert("contact viewed");

        },

        error: function(xhr, status, error) {

            // Handle errors

            console.error(error);

        }

    });

});


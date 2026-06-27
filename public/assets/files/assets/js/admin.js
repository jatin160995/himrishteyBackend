$(document).ready(function() {
    $(document).on('click', '#editMember', function() {
        var id = $(this).data('id');
        var url = $('#data_url').data('url');
        $.ajax({
            url: url + '/admin/get-member/'+id, 
            type: 'get', 
            success: function(response) {

            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    });
});

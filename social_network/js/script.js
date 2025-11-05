$(document).ready(function(){

    // Add Post
    $('#postForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: 'ajax/add_post.php',
        type: 'POST',
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(response){
            $('#posts').prepend(response); // Prepend new post
            $('#postForm')[0].reset();     // Clear form
        }
    });
});


    // Event delegation for dynamic elements

    // Delete Post
    $(document).on('click', '.delete-btn', function(){
    let id = $(this).data('id');
    let postDiv = $('#post-' + id);

    $.post('ajax/delete_post.php', {id: id}, function(){
        postDiv.remove();
    });
});

    // Like / Dislike Post
    $(document).on('click', '.like-btn, .dislike-btn', function(){
    let button = $(this);
    let postDiv = button.closest('.post');
    let id = button.data('id');
    let type = button.hasClass('like-btn') ? 'like' : 'dislike';

    $.post('ajax/like_post.php', {id: id, type: type}, function(data){
        let res = JSON.parse(data);
        if(!res.error){
            postDiv.find('.like-count').text(res.likes);
            postDiv.find('.dislike-count').text(res.dislikes);
        }
    });
});

    // Update Profile
    $('#updateProfileForm').submit(function(e){
        e.preventDefault();
        $.ajax({
            url: 'ajax/update_profile.php',
            type: 'POST',
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function(response){
                alert(response);
                location.reload();
            }
        });
    });

});

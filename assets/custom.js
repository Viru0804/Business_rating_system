$(document).ready(function(){

    // Initialize star rating (modal)
    $('#starRating').raty({
        half: true,
        click: function(score){
            $('#ratingValue').val(score);
        }
    });

});
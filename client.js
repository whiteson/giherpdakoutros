/* JS File */

// Start Ready
$(document).ready(function() {  

	// Icon Click Focus
	$('div.icon').click(function(){
		$('input#client').focus();
	});

	// Live Search
	// On Search Submit and Get Results
    function search() {
	    var query_value = $('input#client').val();
	    $('b#search-string2').text(query_value);
		if(query_value !== ''){
			$.ajax({
				type: "POST",
				url: "client-search.php",
				data: { query: query_value },
				cache: false,
				success: function(html){
					$("ul#results2").html(html);
				}
			});
		}return false;    
	}

	$("input#client").live("keyup", function(e) {
		// Set Timeout
	    clearTimeout($.data(this, 'timer'));

	    // Set Search String
	    var search_string = $(this).val();

	    // Do Search
	    if (search_string == '') {
	    	$("ul#results2").fadeOut();
	    	$('h4#results2-text').fadeOut();
	    }else{
	    	$("ul#results2").fadeIn();
	    	$('h4#results2-text').fadeIn();
	    	$(this).data('timer', setTimeout(search, 100));
	    };
	    
	});

});

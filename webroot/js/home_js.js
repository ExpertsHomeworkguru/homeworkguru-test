/*Make div height equal*/
function equalHeight(group) {

	var tallest = 0;
	group.each(function() {
		var thisHeight = $(this).height();
		if(thisHeight > tallest) {
			tallest = thisHeight;
		}
	});
	group.height(tallest);
}

/*Close */



   

function fetchCourses(obj){
	$courseTypeId = $(obj).val();
	$.ajax({url: "Users/fetchCourse/"+$courseTypeId,
	type: 'GET',
	success: function(result){
		$("#course_id").html(result);
	  }});

}



jQuery(document).ready(function() {
	
	equalHeight($(".eql"));
	
var shgt =  $(window).height()
if(shgt>550){
shgt = 620;
$("#scroll").css("height",shgt);	
}else{
$("#scroll").css("height",shgt);	
}
	

/*$("#promo2").trigger('click');*/








$("#SubjectTopics").click(function () {

var videourl = 'http://google.com/';

$("#subject").fancybox({
				'width'				: 800,
				'height'			: 288,
				'autoScale'			: false,
				'transitionIn'			: 'fade',
				'transitionOut'			: 'fade',
				'type'				: 'iframe',
				'href' : videourl
			});		
		
		 $("#subject").trigger('click');
		
				   });
				   
				   
				   /*Search box*/
$(".inptarea,.inptbx").focus(function(srcc){
				if ($(this).val() == $(this)[0].title){
					
				

					$(this).removeClass("grytxt");
					$(this).val("");       
					}    
				});

$(".inptarea,.inptbx").blur(function(){
if ($(this).val() == "")
	{
		$(this).addClass("grytxt");
		$(this).val($(this)[0].title);
	}
});

/*Seach box small txt js*/  
$(".inptarea,.inptbx").blur(); 
				   






				   
				   
				   
				   
				   
				   
				   
				   
				   
				   
				   });
				   
				   
				   (function(d, s, id) {
 var js, fjs = d.getElementsByTagName(s)[0];
 if (d.getElementById(id)) return;
 js = d.createElement(s); js.id = id;
 js.src = "//connect.facebook.net/en_US/all.js#xfbml=1";
 fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));


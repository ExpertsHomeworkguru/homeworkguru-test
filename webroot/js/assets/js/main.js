"use strict";

$(document).ready(function () {
	
// navigation 
if ($("#nav-transparent").length !== 0) {
	if ($(window).width() > 991) {
		$("#nav-transparent #main_logo").css("display", "none")
	} else {
		$("#nav-transparent #light_logo").css("display", "none")
	}
	$(window).scroll(function () {
		var scroll = $(window).scrollTop();
		if ($(window).width() > 991) {
			if (scroll > 30) {
				$(".navigation-fixed-wrapper").addClass("nav-white-bg");
				$("#nav-transparent #main_logo").css("display", "inline-block");
				$("#nav-transparent #light_logo").css("display", "none")
			} else {
				$(".navigation-fixed-wrapper").removeClass("nav-white-bg");
				$("#nav-transparent #light_logo").css("display", "inline-block");
				$("#nav-transparent #main_logo").css("display", "none")
			}
		}
	})
}
$("#tkh-navigation").navigation({
	overlayColor: "rgba(0,0,0,0.6)"
});
$("#tkh-navigation").fixed({
	offset: 20
});
if ($("#navigation-push").length !== 0) {
	if ($(window).width() > 991) {
		$("#navigation-push").find($(".nav-menus-wrapper").addClass("nav-menus-wrapper-open"));
		$("#navigation-push").find($(".nav-menus-wrapper-close-button").hide());
		$("#navigation-push").find($(".small-size-header").hide())
	}
}

// top categories carousel
$(".topCategories-carousel").owlCarousel({
        dots: !1,
		loop: !0,
		nav: !1,
		margin: 25,
		responsiveClass: !0,
		autoplay: !0,
		smartSpeed: 950,
		autoplayTimeout: 6000,
		autoplayHoverPause: !0,
		navText: ["<i class='fa fa-angle-left' aria-hidden='true'></i>", "<i class='fa fa-angle-right' aria-hidden='true'></i>"],
		items: 4,
		responsive: {
			0: {
				items: 1
			},
			768: {
				items: 3
			},
			991: {
				items: 4
			},
			1200: {
				items: 4
			},
			1920: {
				items: 4
			}
		}
});

// similar teachers carousel
$(".similarTeachers-carousel").owlCarousel({
	dots: !1,
	loop: !0,
	nav: !1,
	margin: 25,
	responsiveClass: !0,
	autoplay: !0,
	smartSpeed: 950,
	autoplayTimeout: 6000,
	autoplayHoverPause: !0,
	navText: ["<i class='fa fa-angle-left' aria-hidden='true'></i>", "<i class='fa fa-angle-right' aria-hidden='true'></i>"],
	items: 4,
	responsive: {
		0: {
			items: 1
		},
		768: {
			items: 2
		},
		991: {
			items: 3
		},
		1200: {
			items: 3
		},
		1920: {
			items: 3
		}
	}
});

//preloader
$('#preloader').fadeOut('normall', function () {
	$(this).remove()
});

//scroll top and bottom
$(window).scroll(function () {
	if ($(this).scrollTop() > 500) {
		$(".scroll-to-top").fadeIn(400)
	} else {
		$(".scroll-to-top").fadeOut(400)
	}
});
$(".scroll-to-top").on('click', function (event) {
	event.preventDefault();
	$("html, body").animate({
		scrollTop: 0
	}, 600)
});
new WOW().init()
});

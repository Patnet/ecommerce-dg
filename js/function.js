(function ($) {
    "use strict";
	
	var $window = $(window); 
	var $body = $('body'); 

	/* SmoothScroll */
	const lenis = new Lenis({ autoRaf: true, wheelMultiplier: 1.5, touchMultiplier: 1.5 });

	/* Preloader Effect */
	$window.on('load', function(){
		$(".preloader").fadeOut(600);
	});

	/* Sticky Header */	
	if($('.active-sticky-header').length){
		$window.on('resize', function(){
			setHeaderHeight();
		});

		function setHeaderHeight(){
	 		$("header.active-sticky-header").css("height", $('header.active-sticky-header .header-sticky').outerHeight());
		}	
	
		$window.on("scroll", function() {
			var fromTop = $(window).scrollTop();
			setHeaderHeight();
			var headerHeight = $('header.active-sticky-header .header-sticky').outerHeight()
			$("header.active-sticky-header .header-sticky").toggleClass("hide", (fromTop > headerHeight + 100));
			$("header.active-sticky-header .header-sticky").toggleClass("active", (fromTop > 600));
		});
	}
	
	/* Slick Menu JS */
	$('#menu').slicknav({
		label : '',
		prependTo : '.responsive-menu'
	});

	if($("a[href='#top']").length){
		$(document).on("click", "a[href='#top']", function() {
			$("html, body").animate({ scrollTop: 0 }, "slow");
			return false;
		});
	}

	/* Program Item List Start */
	var $why_choose_item_list = $('.why-choose-item-list');
	if ($why_choose_item_list.length) {
		var $why_choose_item = $why_choose_item_list.find('.why-choose-item');

		if ($why_choose_item.length) {
			$why_choose_item.on({
				mouseenter: function () {
					if (!$(this).hasClass('active')) {
						$why_choose_item.removeClass('active'); 
						$(this).addClass('active'); 
					}
				},
				mouseleave: function () {
					// Optional: Add logic for mouse leave if needed
				}
			});
		}
	}
	/* Program Item List End */

	/* Testimonial Slider JS */
	if ($('.testimonial-slider').length) {
		const testimonials_slider = new Swiper('.testimonial-slider .swiper', {
			slidesPerView : 1,
			speed: 1500,
			spaceBetween: 20,
			loop: true,
			autoplay: {
				delay: 5000,
			},
			breakpoints: {
				768:{
					slidesPerView: 2,
				},
				1024:{
					slidesPerView: 3,
				},
			}
		});
	}

	/* Product Single Image Slider JS */
	// THUMBNAILS (LEFT)
	var swiperThumbs = new Swiper(".product-single-image-slider", {
		slidesPerView: 3,
		spaceBetween: 10,
		loop: true,
		speed: 1000,
		watchSlidesProgress: true,
		slideToClickedSlide: true,
		breakpoints: {
			767:{
				slidesPerView: 4,
				spaceBetween: 20,
			}
		}
	});

	// MAIN IMAGE (RIGHT)
	var swiperMain = new Swiper(".product-single-image-item", {
		spaceBetween: 0,
		slidesPerView: 1,
		allowTouchMove: false,
		loop: true,
		speed: 1000,
		thumbs: {
			swiper: swiperThumbs,
		},
	});

	/* Youtube Background Video JS */
	if ($('#youtubevideo').length) {
		var myPlayer = $("#youtubevideo").YTPlayer();
	}

	/* Init Counter */
	if ($('.counter').length) {
		$('.counter').counterUp({ delay: 6, time: 3000 });
	}

	/* Image Reveal Animation */
	if ($('.reveal').length) {
        gsap.registerPlugin(ScrollTrigger);
        let revealContainers = document.querySelectorAll(".reveal");
        revealContainers.forEach((container) => {
            let image = container.querySelector("img");
            let tl = gsap.timeline({
                scrollTrigger: {
                    trigger: container,
                    toggleActions: "play none none none"
                }
            });
            tl.set(container, {
                autoAlpha: 1
            });
            tl.from(container, 1, {
                xPercent: -100,
                ease: Power2.out
            });
            tl.from(image, 1, {
                xPercent: 100,
                scale: 1,
                delay: -1,
                ease: Power2.out
            });
        });
    }

	/* Text Effect Animation */
	function initHeadingAnimation() {
		
		if($('.text-effect').length) {
			var textheading = $(".text-effect");

			if(textheading.length === 0) return; gsap.registerPlugin(SplitText); textheading.each(function(index, el) {
				
				el.split = new SplitText(el, { 
					type: "lines,words,chars",
					linesClass: "split-line"
				});
				
				if( $(el).hasClass('text-effect') ){
					gsap.set(el.split.chars, {
						opacity: .3,
						x: "-7",
					});
				}
				el.anim = gsap.to(el.split.chars, {
					scrollTrigger: {
						trigger: el,
						start: "top 92%",
						end: "top 60%",
						markers: false,
						scrub: 1,
					},

					x: "0",
					y: "0",
					opacity: 1,
					duration: .7,
					stagger: 0.2,
				});
				
			});
		}
		
		if ($('.text-anime-style-1').length) {
			let staggerAmount 	= 0.05,
				translateXValue = 0,
				delayValue 		= 0.5,
			   animatedTextElements = document.querySelectorAll('.text-anime-style-1');
			
			animatedTextElements.forEach((element) => {
				let animationSplitText = new SplitText(element, { type: "chars, words" });
					gsap.from(animationSplitText.words, {
					duration: 1,
					delay: delayValue,
					x: 20,
					autoAlpha: 0,
					stagger: staggerAmount,
					scrollTrigger: { trigger: element, start: "top 85%" },
					});
			});		
		}
		
		if ($('.text-anime-style-2').length) {				
			let	 staggerAmount 		= 0.03,
				 translateXValue	= 20,
				 delayValue 		= 0.1,
				 easeType 			= "power2.out",
				 animatedTextElements = document.querySelectorAll('.text-anime-style-2');
			
			animatedTextElements.forEach((element) => {
				let animationSplitText = new SplitText(element, { type: "chars, words" });
					gsap.from(animationSplitText.chars, {
						duration: 1,
						delay: delayValue,
						x: translateXValue,
						autoAlpha: 0,
						stagger: staggerAmount,
						ease: easeType,
						scrollTrigger: { trigger: element, start: "top 85%"},
					});
			});		
		}
		
		if ($('.text-anime-style-3').length) {		
			let	animatedTextElements = document.querySelectorAll('.text-anime-style-3');
			
			 animatedTextElements.forEach((element) => {
				//Reset if needed
				if (element.animation) {
					element.animation.progress(1).kill();
					element.split.revert();
				}

				element.split = new SplitText(element, {
					type: "lines,words,chars",
					linesClass: "split-line",
				});
				gsap.set(element, { perspective: 400 });

				gsap.set(element.split.chars, {
					opacity: 0,
					x: "50",
				});

				element.animation = gsap.to(element.split.chars, {
					scrollTrigger: { trigger: element,	start: "top 90%" },
					x: "0",
					y: "0",
					rotateX: "0",
					opacity: 1,
					duration: 1,
					ease: Back.easeOut,
					stagger: 0.02,
				});
			});		
		}
	}
	
	if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => {
            initHeadingAnimation();
        });
    } else {
        window.addEventListener("load", initHeadingAnimation);
    }

	/* Parallaxie js */
	var $parallaxie = $('.parallaxie');
	if($parallaxie.length && ($window.width() > 1024))
	{
		if ($window.width() > 768) {
			$parallaxie.parallaxie({
				speed: 0.55,
				offset: 0,
			});
		}
	}

	/* Contact form validation */
	var $contactform = $("#contactForm");
	$contactform.validator({focus: false}).on("submit", function (event) {
		if (!event.isDefaultPrevented()) {
			event.preventDefault();
			submitForm();
		}
	});

	function submitForm(){
		/* Ajax call to submit form */
		$.ajax({
			type: "POST",
			url: $contactform.attr("action"),
			data: $contactform.serialize(),
			success : function(text){
				if (text === "success"){
					formSuccess();
				} else {
					submitMSG(false,text);
				}
			}
		});
	}

	function formSuccess(){
		var message = $contactform.data("success-message") || "Message Sent Successfully!";
		$contactform[0].reset();
		submitMSG(true, message)
	}

	function submitMSG(valid, msg){
		if(valid){
			var msgClasses = "h4 text-success";
		} else {
			var msgClasses = "h4 text-danger";
		}
		$("#msgSubmit").removeClass().addClass(msgClasses).text(msg);
		if (window.showToast) {
			window.showToast(msg, valid ? "success" : "error");
		}
	}
	/* Contact form validation end */

	/* Animated Wow Js */	
	new WOW().init();

	/* Popup Video */
	if ($('.popup-video').length) {
		$('.popup-video').magnificPopup({
			type: 'iframe',
			mainClass: 'mfp-fade',
			removalDelay: 160,
			preloader: false,
			fixedContentPos: true
		});
	}

	/* product quantity Input Js */
	document.querySelectorAll(".qty-box").forEach(box => {
		const input = box.querySelector(".qty-input");

		box.querySelector(".plus").onclick = () =>
		input.value = String(+input.value + 1).padStart(2, "0");

		box.querySelector(".minus").onclick = () =>
		input.value = String(Math.max(1, +input.value - 1)).padStart(2, "0");
	});

	/* Countdown Js */
	document.querySelectorAll(".countdown").forEach((el) => {
	const end = new Date(el.dataset.date).getTime();
	const get = (s) => el.querySelector(`.${s}`);
	const [d, h, m, s] = ["days", "hours", "minutes", "seconds"].map(get);

	const timer = setInterval(() => {
		const diff = end - Date.now();

		if (diff <= 0) {
			[d, h, m, s].forEach((el) => el && (el.textContent = "00"));
			return clearInterval(timer);
			}

			const pad = (n) => String(n).padStart(2, "0");
			d && (d.textContent = pad(Math.floor(diff / 86400000)));
			h && (h.textContent = pad(Math.floor(diff / 3600000) % 24));
			m && (m.textContent = pad(Math.floor(diff / 60000) % 60));
			s && (s.textContent = pad(Math.floor(diff / 1000) % 60));
		}, 1000);
	});


})(jQuery);

/* Site-wide toast notifications */
(function () {
	function showToast(message, type) {
		type = type === 'error' ? 'error' : 'success';

		var toast = document.createElement('div');
		toast.className = 'site-toast';
		toast.setAttribute('data-type', type);

		var status = document.createElement('div');
		status.setAttribute('role', type === 'error' ? 'alert' : 'status');

		var icon = document.createElement('i');
		icon.className = 'fa-solid ' + (type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check');
		status.appendChild(icon);

		var text = document.createElement('span');
		text.textContent = message;
		status.appendChild(text);

		var closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.setAttribute('aria-label', 'Close');
		closeBtn.innerHTML = '<i class="fa-solid fa-xmark"></i>';

		toast.appendChild(status);
		toast.appendChild(closeBtn);
		document.body.appendChild(toast);

		var timeout = window.setTimeout(remove, type === 'error' ? 9000 : 6000);

		function remove() {
			window.clearTimeout(timeout);
			toast.remove();
		}

		closeBtn.addEventListener('click', remove);
	}

	window.showToast = showToast;

	document.addEventListener('DOMContentLoaded', function () {
		if (window.__flash && window.__flash.message) {
			showToast(window.__flash.message, window.__flash.type);
		}
	});
})();
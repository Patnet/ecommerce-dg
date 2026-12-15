(function ($) {
    "use strict";
	
	var $window = $(window); 
	var $body = $('body'); 

	/* Close the account menu when clicking outside it. */
	var accountMenu = document.querySelector('.header-account > details');
	if (accountMenu) {
		document.addEventListener('click', function (event) {
			if (accountMenu.open && !accountMenu.contains(event.target)) {
				accountMenu.open = false;
			}
		}, true);
	}

	/* SmoothScroll */
	if (typeof Lenis === 'function' && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
		new Lenis({ autoRaf: true, wheelMultiplier: 1.5, touchMultiplier: 1.5 });
	}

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

	/* Product gallery */
	const gallery = document.querySelector('.product-single-image-box');
	if (gallery) {
		const thumbs = gallery.querySelector('.product-gallery-thumbs');
		const previous = gallery.querySelector('.product-gallery-prev');
		const next = gallery.querySelector('.product-gallery-next');
		if (thumbs) {
			const thumbnails = [...thumbs.querySelectorAll('button')];
			const photos = new Swiper(gallery.querySelector('.product-single-image-item'), {
				rewind: true,
				speed: matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 280,
				navigation: { prevEl: previous, nextEl: next },
				a11y: {
					prevSlideMessage: previous.getAttribute('aria-label'),
					nextSlideMessage: next.getAttribute('aria-label')
				}
			});
			thumbnails.forEach((thumb, index) => {
				thumb.addEventListener('click', () => photos.slideTo(index));
			});
			photos.on('slideChange', () => {
				thumbnails.forEach((thumb, index) => {
					thumb.setAttribute('aria-pressed', String(index === photos.activeIndex));
				});
				const selected = thumbnails[photos.activeIndex];
				thumbs.scrollLeft = selected.offsetLeft - (thumbs.clientWidth - selected.offsetWidth) / 2;
			});
		}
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

	/* Contact form uses browser validation and renders server messages as text. */
	const contactForm = document.getElementById('contactForm');
	contactForm?.addEventListener('submit', async (event) => {
		event.preventDefault();
		const button = event.submitter || contactForm.querySelector('button[type="submit"]');
		if (window.ctaPending?.has(button)) return;
		const stop = window.ctaPending?.start(button);
		const status = document.getElementById('msgSubmit');
		let message = contactForm.dataset.errorMessage;
		let success = false;

		try {
			const response = await fetch(contactForm.action, {
				method: 'POST',
				body: new FormData(contactForm),
			});
			if (response.ok) {
				const result = await response.text();
				success = result.trim() === 'success';
				message = success ? contactForm.dataset.successMessage : (result || message);
				if (success) contactForm.reset();
			}
		} catch {
			// Keep the localized error message and let the visitor retry.
		} finally {
			stop?.();
		}
		status.classList.toggle('text-success', success);
		status.classList.toggle('text-danger', !success);
		status.textContent = message;
		window.showToast?.(message, success ? 'success' : 'error');
	});

	/* Scroll animations */
	new WOW().init();

	const productPrice = document.querySelector('[data-product-price]');
	if (productPrice) {
		const regularPrice = document.querySelector('[data-product-regular-price]');
		const formatPrice = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' });
		document.querySelectorAll('input[name="variant_id"][data-price-cents]').forEach((option) => {
			option.addEventListener('change', () => {
				if (!option.checked) return;
				productPrice.textContent = formatPrice.format(Number(option.dataset.priceCents) / 100);
				if (regularPrice) regularPrice.textContent = formatPrice.format(Number(option.dataset.regularPriceCents) / 100);
			});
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

})(jQuery);

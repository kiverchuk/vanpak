$(document).ready(function () {
	$('body').addClass('ready');

	$('.toggle-menu').on('click', function () {
		$('html').toggleClass('open-menu');
	});
	$('.page-fader').on('click', function () {
		$('html').removeClass('open-menu');
	});

	$('a.js_goto').click(function () {
		$('html').removeClass('open-menu');
		$('html, body').animate({
			scrollTop: $($(this).attr('href')).offset().top
		}, {
			queue: false,
			duration: 500
		});
	});

	$('.js_modalVideo').magnificPopup({
		type: 'iframe',
		preloader: false,
		fixedContentPos: true
	});

	selectLang();
	navMenu();
});

function selectLang() {
	$('.select-lang').each(function () {
		var hold = $(this);
		var link = hold.find('.toggle');

		link.on('click', function () {
			hold.toggleClass('open');
		});

		hold.hover(function () {
			hold.addClass('hovering');
		}, function () {
			hold.removeClass('hovering');
		});

		$('body').click(function () {
			if (!hold.hasClass('hovering')) {
				hold.removeClass('open');
			}
		});

		$(document).keyup(function (e) {
			if (e.keyCode === 27) {
				hold.removeClass('open');
			}
		});

	});
}

function navMenu() {
	$('.nav-menu').each(function () {
		var hold = $(this);
		var sli = $(this).find('.swiper-container');
		var links = hold.find('.js_goto');
		var ind = 80;

		var navSwiper = new Swiper(sli, {
			slidesPerView: 'auto',
			freeMode: true,
			speed: 200
		});

		links.each(function () {
			var link = $(this);
			var block = $(link.attr('href'));

			var _scroll = function () {
				if (block.offset().top <= ($(window).scrollTop() + ind)) {
					block.addClass('visible');
					link.addClass('active');
					navSwiper.slideTo(link.parent('.swiper-slide').index());
				} else {
					block.removeClass('visible');
					link.removeClass('active');
				}
				if ((block.offset().top + block.outerHeight()) < ($(window).scrollTop() + ind)) {
					block.removeClass('visible');
					link.removeClass('active');
				}
			};

			_scroll();
			$(window).on('scroll', _scroll);
		});

	});
}

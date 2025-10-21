$(document).ready(function () {
		initFAQ();
});

var initFAQ = function () {
		$('.faq-title').on('click', function () {
				$(this).toggleClass('open');
				$(this).parent().find('.faq-title').not(this).removeClass('open');
		});

		var _resize = function () {
				$('.faq-descr').each(function () {
						var el = $(this)[0];
						$(this).css({
								'--height': el.scrollHeight + 'px'
						});
				});
		};

		_resize();
		$(window).on('resize', _resize);
};

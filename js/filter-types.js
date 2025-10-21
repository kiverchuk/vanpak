$(document).ready(function () {
		initFilterTypes();
});

var initFilterTypes = function () {
		$('.filter-types').each(function () {
				var hold = $(this);
				var max = 14;
				var num = hold.find('> *').length - 1;

				if (num > max) {
						hold.find('.num-here').html(num - max);
						hold.addClass('has-more');
				} else {
						hold.removeClass('has-more');
				}

				hold.find('.more > .btn').on('click', function () {
						hold.toggleClass('open');
				});
		});
};

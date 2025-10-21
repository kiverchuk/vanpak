$(document).ready(function () {
	initContactsForm();
});


var initContactsForm = function () {
		$('.contacts-form').each(function () {
				var hold = $(this);
				var go = hold.find('.submit-btn');
				var dest = hold.find('.contacts-form-notification');

				var _openNotif = function () {
						dest.attr('open', true);
						dest.removeAttr('inert');
						setTimeout(function () {
								dest.addClass('open');
						}, 500);
				};

				var _closeNotif = function () {
						dest.addClass('close');
						setTimeout(function () {
								dest.removeAttr('open');
								dest.attr('inert', true);
								dest.removeClass('open close');
						}, 500);
				};

				go.on('click', function () {
						// Check form here, if ok =>
						hold.addClass('sent');
						_openNotif();
				});

				dest.find('.link-close').on('click', function () {
						hold.removeClass('sent');
						_closeNotif();
				});

		});
};



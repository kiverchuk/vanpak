$(document).ready(function () {
  initHeaderResize();
  initHeader();
  initBtns();
  initModal();
  initTopNotification();
  initFooter();
  initTextarea();
  initInputTel();
});

var initInputTel = function () {
  $('input[type="tel"]').inputmask({
    mask: '(999) 999-9999',
    inputmode: 'tel',
  });
};

var initTextarea = function () {
  $('textarea.js_autosize')
    .each(function () {
      this.style.height = this.scrollHeight + 'px';
      this.style.overflowY = 'hidden';
    })
    .on('input', function () {
      this.style.height = 'auto';
      this.style.height = this.scrollHeight + 'px';
    });
};

var initFooter = function () {
  $('.foot-menu')
    .find('.title')
    .on('click', function () {
      var par = $(this).closest('.foot-menu');

      if ($(this).parent().hasClass('open')) {
        $(this).parent().removeClass('open');
      } else {
        par.find('.open').removeClass('open');
        $(this).parent().addClass('open');
      }
    });

  var _resize = function () {
    $('.foot-menu')
      .find('ul ul')
      .each(function () {
        var el = $(this)[0];
        $(this).css({
          '--height': el.scrollHeight + 'px',
        });
      });
  };

  _resize();
  $(window).on('resize', _resize);
};

var initBtns = function () {
  $('.btn').each(function () {
    var link = $(this);

    link
      .on('mouseenter', function (e) {
        var parentOffset = $(this).offset(),
          relX = e.pageX - parentOffset.left,
          relY = e.pageY - parentOffset.top;
        $(this).css({
          '--top': relY.toFixed(2) + 'px',
          '--left': relX.toFixed(2) + 'px',
        });
      })
      .on('mouseout', function (e) {
        var parentOffset = $(this).offset(),
          relX = e.pageX - parentOffset.left,
          relY = e.pageY - parentOffset.top;
        $(this).css({
          '--top': relY.toFixed(2) + 'px',
          '--left': relX.toFixed(2) + 'px',
        });
      });
  });
};

var initHeaderResize = function () {
  $('html').css({
    '--top-content': $('.top-content').outerHeight() + 'px',
  });
};
$(window).on('resize', initHeaderResize);

var initHeader = function () {
  $('.head-toggle-menu, .head-menu-fader, .head-menu-close').on('click', function () {
    $('.head-menu').find('li:has(> .sub-sub)').removeClass('open');
    $('html').toggleClass('open-menu');
    return false;
  });

  $('.head-menu')
    .find('li:has(> .sub-sub)')
    .each(function () {
      var el = $(this);
      var link = el.find('> *:not(.sub-sub)');
      var linkClose = el.find('.back').find('> *');

      link.on('click', function () {
        if ($('.head-toggle-menu').is(':visible')) {
          el.toggleClass('open');
          return false;
        }
      });
      linkClose.on('click', function () {
        el.removeClass('open');
      });
    });
};

var initModal = function () {
  $('.js_modal').on('click', function () {
    var dest = $($(this).attr('href'));
    dest.attr('open', true);
    dest.removeAttr('inert');
    setTimeout(function () {
      dest.addClass('open');
    }, 10);
    return false;
  });

  var _closeModal = function () {
    var hold = $('.modal-wrap.open');

    hold.addClass('close');
    setTimeout(function () {
      hold.removeAttr('open');
      hold.attr('inert', true);
      hold.removeClass('open close');
    }, 400);
  };

  $('.modal-fader').on('click', function () {
    _closeModal();
  });
  $('.modal-close').on('click', function () {
    _closeModal();
    return false;
  });

  $(document).keyup(function (e) {
    if (e.keyCode === 27) {
      _closeModal();
    }
  });

  $('.js_sendExample').on('click', function () {
    _closeModal();

    var dest = $('#thankyou');
    dest.attr('open', true);
    dest.removeAttr('inert');
    setTimeout(function () {
      dest.addClass('open');
    }, 10);
  });
};

var initTopNotification = function () {
  var dest = $('.top-notification');

  var _open = function () {
    dest.attr('open', true);
    dest.removeAttr('inert');
    setTimeout(function () {
      dest.addClass('open');
      initHeaderResize();
    }, 10);
  };

  var _close = function () {
    dest.removeAttr('open');
    dest.attr('inert', true);
    dest.removeClass('open');
  };

  _open();
  dest.find('.link-close').on('click', function () {
    _close();
  });
};

const callBtn = document.querySelector('.btn-form-call');

if (callBtn) {
  callBtn.addEventListener('click', async (e) => {
    const name = document.querySelector('.call-name');
    const tel = document.querySelector('.call-tel');

    let isError = false;

    if (name.value.trim().length < 1) {
      isError = true;
      const elementError = name.nextElementSibling.nextElementSibling;

      name.classList.add('invalid');
      elementError.style.display = 'block';
    }

    if (tel.value.trim().length < 1) {
      isError = true;
      const elementError = tel.nextElementSibling.nextElementSibling;

      tel.classList.add('invalid');
      elementError.style.display = 'block';
    }

    if (!isError) {
      let formData = new FormData();
      formData.append('name', name.value);
      formData.append('phone', tel.value);

      const modal = document.querySelector('#thankyou');
      const modalCallBack = document.querySelector('#modal-callback');

      modalCallBack.classList.remove('open');

      modal.classList.add('open');
      modal.setAttribute('open', 'open');
      modal.removeAttribute('inert');

      const res = await fetch('/callform.php', {
        method: 'POST',
        body: formData,
      });
    }
  });
}
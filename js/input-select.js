$(document).ready(function () {
  initInputSelect();
});

var initInputSelect = function () {
  $('.input:has(.input-popup)').each(function () {
    var el = $(this);
    var popup = el.find('.input-popup');
    var inp = el.find('input');

    var _open = function () {
      popup.addClass('open');
    };

    var _close = function () {
      popup.removeClass('open');
    };

    var _change = function () {
      var input, filter, ul, li, a, i, txtValue;
      input = inp[0];
      filter = input.value.toUpperCase();
      ul = popup[0];
      li = ul.getElementsByTagName('div');

      for (i = 0; i < li.length; i++) {
        a = li[i];
        txtValue = a.textContent || a.innerText;

        // split filter by spaces, gives ["app", "MN"] in your example
        let filters = filter.split(' ');

        // remove the empty filters (if your filter string
        // starts or ends by a space) since they are source of errors

        // Array.filter takes in parameter a function returning a boolean
        // it create a new array containing only element where
        // the function returned truthy value

        // here we return the length of the string which is falsy (== 0) for ""
        // and truthy for every other string (!= 0)
        filters = filters.filter((f) => f.length);

        let shouldDisplay = true;
        // test each filter and store true only if string contains all filter
        filters.forEach((filt) => {
          shouldDisplay = shouldDisplay && txtValue.toUpperCase().includes(filt);
        });

        // update visibility
        // set visible if the string include all filters
        // or if there is no filter
        li[i].style.display = shouldDisplay || filters.length === 0 ? '' : 'none';
      }

      if (popup.find('> *:visible').length > 0) {
        _open();
      } else {
        _close();
      }
    };

    popup.find('> *').on('click', function () {
      var link = $(this);
      inp.val(link.html());
      _close();
    });

    $(document).mouseup(function (e) {
      if (!inp.is(e.target) && !popup.is(e.target) && popup.has(e.target).length === 0) {
        _close();
      }
    });

    $(document).keyup(function (e) {
      if (e.keyCode === 27) {
        _close();
      }
    });

    inp.on('focus keyup', _change);
  });
};

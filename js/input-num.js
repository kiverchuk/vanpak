$(document).ready(function () {
  initInputNum();
});

function initInputNum() {
  $('.input-num').each(function () {
    var hold = $(this);
    var input = hold.find('input');
    var text = +input.val();
    var plus = hold.find('.plus');
    var minus = hold.find('.minus');
    var min = 1;
    var max = hold.data('max');

    console.log(max, 'max');

    input.keydown(function (type) {
      // Мы разрешаем: backspace и delete, стрелки влево\вправо и выделение Ctrl+A
      if (
        type.keyCode === 46 ||
        type.keyCode === 8 ||
        (type.keyCode >= 35 && type.keyCode <= 39) ||
        (type.keyCode === 65 && type.ctrlKey === true)
      ) {
        return;
      } else {
        //Если введена цифра, тогда все хорошо
        if ((type.keyCode < 48 || type.keyCode > 57) && (type.keyCode < 96 || type.keyCode > 105)) {
          return false;
        }
      }
    });

    var _checkminmax = function () {
      if (text < min) {
        text = min;
        input.val(text);
        minus.addClass('disabled');
      }
      if (text > max) {
        text = max;
        input.val(text);
        plus.addClass('disabled');
      }
    };

    input.keyup(function () {
      text = +input.val();
      if (text === min) {
        minus.addClass('disabled');
      } else {
        minus.removeClass('disabled');
      }
      if (text === max) {
        plus.addClass('disabled');
      } else {
        plus.removeClass('disabled');
      }
    });

    _checkminmax();

    input.blur(function () {
      _checkminmax();
    });

    if (text === min) {
      minus.addClass('disabled');
    }

    plus.click(function () {
      var text = +input.val();
      if (text < max - 1) {
        text += 1;
        input.val(text);
        minus.removeClass('disabled');
      } else if (text < max) {
        text += 1;
        input.val(text);
        plus.addClass('disabled');

        if (max == 2) {
          minus.removeClass('disabled');
        }
      }
    });

    if (text === max) {
      plus.addClass('disabled');
    }

    minus.click(function () {
      var text = +input.val();
      if (text > min + 1) {
        text -= 1;
        input.val(text);
        plus.removeClass('disabled');
      } else if (text > min) {
        text -= 1;
        input.val(text);
        minus.addClass('disabled');

        if (max == 2) {
          plus.removeClass('disabled');
        }
      }
    });
  });
}

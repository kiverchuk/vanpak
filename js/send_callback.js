// $(document).ready(function () {
  var $nameInput = $('input[name="name"]');
  var $nameError = $nameInput.next('.input-error');
  if ($nameError.length === 0) {
    $nameError = $('<div class="input-info red" style="display:none;"></div>');
    $nameInput.after($nameError);
  }

  var $emailInput = $('input[name="email"]');
  var $emailError = $emailInput.next('.input-error');
  if ($emailError.length === 0) {
    $emailError = $('<div class="input-info red" style="display:none;"></div>');
    $emailInput.after($emailError);
  }
  var $nameInput2 = $('input[name="name2"]');
  var $nameError2 = $nameInput2.next('.input-error');
  if ($nameError2.length === 0) {
    $nameError2 = $('<div class="input-info red" style="display:none;"></div>');
    $nameInput2.after($nameError2);
  }

  var $emailInput2 = $('input[name="email2"]');
  var $emailError2 = $emailInput2.next('.input-error');
  if ($emailError2.length === 0) {
    $emailError2 = $('<div class="input-info red" style="display:none;"></div>');
    $emailInput2.after($emailError2);
  }

  var $innInput = $('input[name="inn"]');
  var $innError = $innInput.next('.input-error');
  if ($innError.length === 0) {
    $innError = $('<div class="input-info red" style="display:none;"></div>');
    $innInput.after($innError);
  }

  var $adresInput = $('input[name="adres"]');
  var $adresError = $adresInput.next('.input-error');
  if ($adresError.length === 0) {
    $adresError = $('<div class="input-info red" style="display:none;"></div>');
    $adresInput.after($adresError);
  }

  var $pickupPointDesc = $('.for-delivery-pickup h3')
  var $pickupPointError = $pickupPointDesc.next('.input-error');
  if ($pickupPointError.length === 0) {
    $pickupPointError = $('<div class="input-info red" style="display:none;"></div>');
    $pickupPointDesc.after($pickupPointError);
  }
  var $streetInput = $('input[name="street"]');
  var $streetError = $adresInput.next('.input-error');
  if ($streetError.length === 0) {
    $streetError = $('<div class="input-info red" style="display:none;"></div>');
    $streetInput.after($streetError);
  }
  
  var $houseInput = $('input[name="house"]');
  var $houseError = $houseInput.next('.input-error');
  if ($houseError.length === 0) {
    $houseError = $('<div class="input-info red" style="display:none;"></div>');
    $houseInput.after($houseError);
  }

  var $phoneInput = $('input[name="phone"]');
  var $phoneError = $phoneInput.next('.input-error');
  if ($phoneError.length === 0) {
    $phoneError = $('<div class="input-info red" style="display:none;"></div>');
    $phoneInput.after($phoneError);
  }

  var $phoneInput2 = $('input[name="phone2"]');
  var $phoneError2 = $phoneInput2.next('.input-error');
  if ($phoneError2.length === 0) {
    $phoneError2 = $('<div class="input-info red" style="display:none;"></div>');
    $phoneInput2.after($phoneError2);
  }

  var $callMeBackButton = $('.js_sendExample');
  $callMeBackButton.css({ 'pointer-events': 'none' });
  $('.form-el.form-submit').css('cursor', 'pointer');

$(document).ready(function () {

  $phoneInput.inputmask({
    mask: '+7 (999) 999-99-99',
    placeholder: '_',
    clearIncomplete: true,
    showMaskOnHover: true,
    showMaskOnFocus: true, 
  });

  $phoneInput2.inputmask({
    mask: '+7 (999) 999-99-99',
    placeholder: '_',
    clearIncomplete: true,
    showMaskOnHover: true,
    showMaskOnFocus: true, 
  });
});

  function validateName() {
    var value = $.trim($nameInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Имя" обязательно для заполнения';
      isValid = false;
    } else if (/\d/.test(value)) {
      errorMessage = 'Поле "Имя" не должно содержать цифры';
      isValid = false;
    }

    $nameInput.toggleClass('invalid', !isValid);
    $nameError.text(errorMessage).toggle(!isValid);
    return isValid;
  }
  function validateName2() {
    var value = $.trim($nameInput2.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Имя" обязательно для заполнения';
      isValid = false;
    } else if (/\d/.test(value)) {
      errorMessage = 'Поле "Имя" не должно содержать цифры';
      isValid = false;
    }

    $nameInput2.toggleClass('invalid', !isValid);
    $nameError2.text(errorMessage).toggle(!isValid);
    return isValid;
  }
  function validateEmail() {
    var value = $.trim($emailInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Электронная почта" обязательно для заполнения';
      isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
      errorMessage = 'Введите корректный адрес электронной почты';
      isValid = false;
    }

    console.log('click mail1');

    $emailInput.toggleClass('invalid', !isValid);
    $emailError.text(errorMessage).toggle(!isValid);
    return isValid;
  }
  function validateEmail2() {
    var value = $.trim($emailInput2.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Электронная почта" обязательно для заполнения';
      isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
      errorMessage = 'Введите корректный адрес электронной почты';
      isValid = false;
    }

    console.log('click mail2');

    $emailInput2.toggleClass('invalid', !isValid);
    $emailError2.text(errorMessage).toggle(!isValid);
    return isValid;
  }
  function validateInn() {
    var value = $.trim($innInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Название компании или ИНН" обязательно для заполнения';
      isValid = false;
    }

    console.log('click inn');

    $innInput.toggleClass('invalid', !isValid);
    $innError.text(errorMessage).toggle(!isValid);
    return isValid;
  }
  function validateAdres() {
    var value = $.trim($adresInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Город получателя" обязательно для заполнения';
      isValid = false;
    }

    console.log('click address');

    $adresInput.toggleClass('invalid', !isValid);
    $adresError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function validatePickupPoint() {
    var isValid = true;
    var errorMessage = '';


    const mapContent = JSON.parse(localStorage.getItem('mapContent'));
    if (!mapContent || !("code" in mapContent)) {
      errorMessage = 'Пожалуйста, выберите пункт самовывоза на карте';
      isValid = false;
    }



    console.log('validatePickupPoint');

    // $pickupPointDesc.toggleClass('invalid', !isValid);
    $pickupPointError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function validateStreet() {
    var value = $.trim($streetInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Улица" обязательно для заполнения';
      isValid = false;
    }

    console.log('click street');

    $streetInput.toggleClass('invalid', !isValid);
    $streetError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

    function validateHouse() {
    var value = $.trim($houseInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      // errorMessage = 'Поле "Дом" обязательно для заполнения';
      isValid = false;
    }

    console.log('click house');

    $houseInput.toggleClass('invalid', !isValid);
    $houseError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function validatePhone() {
    var value = $.trim($phoneInput.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Телефон" обязательно для заполнения';
      isValid = false;
    } else if (!/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/.test(value)) {
      errorMessage = 'Введите корректный номер телефона';
      isValid = false;
    }

    $phoneInput.toggleClass('invalid', !isValid);
    $phoneError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

    function validatePhone2() {
    var value = $.trim($phoneInput2.val());
    var isValid = true;
    var errorMessage = '';

    if (value === '') {
      errorMessage = 'Поле "Телефон" обязательно для заполнения';
      isValid = false;
    } else if (!/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/.test(value)) {
      errorMessage = 'Введите корректный номер телефона';
      isValid = false;
    }

    $phoneInput2.toggleClass('invalid', !isValid);
    $phoneError2.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function updateButtonState() {
    // var nameValid = validateName();
    // var phoneValid = validatePhone();
    // var emailValid = validateEmail();

    if (nameValid && phoneValid && emailValid) {
      $callMeBackButton.removeClass('disabled').css({
        'pointer-events': 'auto',
      });
    } else {
      $callMeBackButton.addClass('disabled').css({
        'pointer-events': 'none',
      });
    }
  }

  $('input[name="name"]').on('input blur', function () {
    var nameValid = validateName();
  });
  $('input[name="email"]').on('blur', function () {
    var emailValid = validateEmail();
  });
  $('input[name="name2"]').on('input blur', function () {
    var name2Valid = validateName2();
  });
  $('input[name="email2"]').on('blur', function () {
    var email2Valid = validateEmail2();
  });


  $('input[name="inn"]').on('input blur', function () {
    var innValid = validateInn();
  });
  $('input[name="adres"]').on('input blur', function () {
    var addressValid = validateAdres();
  });

  $('input[name="street"]').on('input blur', function () {
    var streetValid = validateStreet();
  });

  $('input[name="house"]').on('input blur', function () {
    var houseValid = validateHouse();
  });

  $(' input[name="phone"]').on('input blur', function () {
    var phoneValid = validatePhone();
  });

  $(' input[name="phone2"]').on('input blur', function () {
    var phone2Valid = validatePhone2();
  });

  $('.form-el.form-submit').on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var nameValid = validateName();
    var phoneValid = validatePhone();
    var emailValid = validateEmail();

    console.log('Name valid:', nameValid);
    console.log('Phone valid:', phoneValid);
    console.log('Email valid:', emailValid);

    if (nameValid && phoneValid && emailValid) {
      var $form = $(this).closest('form');
      $.ajax({
        type: 'POST',
        url: '/send_callback.php',
        data: $form.serialize(),
        beforeSend: function () {
          $form.html('<p style="text-align:center">Отправка...</p>');
        },
        success: function (response) {
          $form.html('<p style="text-align:center">' + response + '</p>');
        },
        error: function (jqXHR) {
          $form.html('<p style="text-align:center">Ошибка: ' + jqXHR.statusText + '</p>');
        },
      });
    } else {
      console.log('Validation failed, modal should not close.');
      return;
    }
  });

  // $(window).on('resize', function () {
  //   if ($hiddenClickArea) {
  //     $hiddenClickArea.css({
  //       top: $callMeBackButton.offset().top,
  //       left: $callMeBackButton.offset().left,
  //       width: $callMeBackButton.outerWidth(),
  //       height: $callMeBackButton.outerHeight(),
  //     });
  //   }
  // });
// });

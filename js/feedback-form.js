$(document).ready(function () {
  var $form = $('.js_feedbackForm');
  var $formWrapper = $('.contacts-form');
  var $nameInput = $form.find('input[name="name"]');
  var $phoneInput = $form.find('input[name="phone"]');
  var $questionInput = $form.find('textarea[name="question"]');
  var $sendButton = $form.find('.submit-btn');
  var $submitArea = $form.find('.form-el.form-submit');
  var $dialog = $('.contacts-form-notification');
  var $dialogClose = $dialog.find('.link-close');
  var $emailInput = $form.find('input[name="email"]');

  var initErrorContainer = function ($input) {
    var $container = $input.closest('.form-el');
    var $error = $container.find('.input-info.red');
    if ($error.length === 0) {
      $error = $('<div class="input-info red" style="display:none;"></div>');
      $container.append($error);
    }
    return $error;
  };

  var $nameError = initErrorContainer($nameInput);
  var $phoneError = initErrorContainer($phoneInput);
  var $questionError = initErrorContainer($questionInput);
  var $emailError = initErrorContainer($emailInput);

  $phoneInput.inputmask({
    mask: '+7 (999) 999-99-99',
    placeholder: '_',
    clearIncomplete: true,
    showMaskOnHover: true,
  });

  var touched = {
    name: false,
    phone: false,
    question: false,
    email: false,
  };

  function validateName() {
    var value = $.trim($nameInput.val());
    var isValid = true;
    var errorMessage = '';

    if (!touched.name) {
      $nameError.hide();
      return value !== '' && !/\d/.test(value);
    }

    if (value === '') {
      errorMessage = 'Поле "Ваше имя" обязательно для заполнения';
      isValid = false;
    } else if (/\d/.test(value)) {
      errorMessage = 'Поле "Ваше имя" не должно содержать цифры';
      isValid = false;
    }

    $nameInput.toggleClass('invalid', !isValid);
    $nameError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function validatePhone() {
    var value = $.trim($phoneInput.val());
    var isValid = true;
    var errorMessage = '';

    if (!touched.phone) {
      $phoneError.hide();
      return value.length === 18 && /^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/.test(value);
    }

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

  function validateEmail() {
    var value = $.trim($emailInput.val());
    var isValid = true;
    var errorMessage = '';
    if (!touched.email) {
      $emailError.hide();
      return /^\S+@\S+\.\S+$/.test(value); // простая проверка на email
    }

    if (value === '') {
      errorMessage = 'Поле "Ваш Email" обязательно для заполнения';
      isValid = false;
    } else if (!/^\S+@\S+\.\S+$/.test(value)) {
      errorMessage = 'Введите корректный адрес электронной почты';
      isValid = false;
    }

    $emailInput.toggleClass('invalid', !isValid);
    $emailError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function validateQuestion() {
    var value = $.trim($questionInput.val());
    var isValid = true;
    var errorMessage = '';

    if (!touched.question) {
      $questionError.hide();
      return value !== '';
    }

    if (value === '') {
      errorMessage = 'Поле "Ваш вопрос" обязательно для заполнения';
      isValid = false;
    }

    $questionInput.toggleClass('invalid', !isValid);
    $questionError.text(errorMessage).toggle(!isValid);
    return isValid;
  }

  function setupValidation($input, validateFn, fieldName) {
    $input
      //   .on('input', function () {
      //     if (!touched[fieldName]) touched[fieldName] = true;
      //     validateFn();
      //     updateSubmitButton();
      //   })
      .on('blur', function () {
        if (!touched[fieldName]) touched[fieldName] = true;
        validateFn();
        updateSubmitButton();
      });
  }

  function updateSubmitButton() {
    var isFormValid = validateName() && validatePhone() && validateQuestion();
    $sendButton.css('pointer-events', isFormValid ? 'auto' : 'none');
    return isFormValid;
  }

  setupValidation($nameInput, validateName, 'name');
  setupValidation($phoneInput, validatePhone, 'phone');
  setupValidation($questionInput, validateQuestion, 'question');
  setupValidation($emailInput, validateEmail, 'email');

  $sendButton.css('pointer-events', 'none');
  $submitArea.css('cursor', 'pointer');

  $submitArea.on('click', function (e) {
    e.preventDefault();

    Object.keys(touched).forEach((key) => (touched[key] = true));

    const nameValid = validateName();
    const phoneValid = validatePhone();
    const questionValid = validateQuestion();
    const emailValid = validateEmail();

    if (nameValid && phoneValid && questionValid) {
      $sendButton.css('pointer-events', 'none');
      $.ajax({
        type: 'POST',
        url: '/feedback_form.php',
        data: $form.serialize(),
        success: function (response) {
          console.log('test');
          $formWrapper.addClass('sent');
          $dialog.addClass('open');
          document.querySelectorAll('input, textarea').forEach(element => {
            element.value = '';
          });
          // if (!$dialog[0].open) {
          //   $dialog[0].showModal?.() || $dialog.attr('open', true);
          // }

        },
        error: function (jqXHR) {
          alert('Ошибка при отправке: ' + jqXHR.statusText);
          $sendButton.css('pointer-events', 'auto');
        },
      });
    }
  });
  $dialogClose.on('click', function () {
          $dialog.removeClass('open');
          $formWrapper.removeClass('sent');

  });

  // $dialogClose.on('click', function () {
  //   $dialog[0].close?.() || $dialog.removeAttr('open');
  //   $form[0].reset();
  //   $form.find('.invalid').removeClass('invalid');
  //   $form.find('.input-info.red').hide().text('');
  //   Object.keys(touched).forEach((key) => (touched[key] = false));

  //   updateSubmitButton();
  // });
});

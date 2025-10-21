const couopnsButton = document.querySelector('.click-coupons');

couopnsButton.addEventListener('click', handleFormSubmit);

async function handleFormSubmit(e) {
  e.preventDefault();

  console.log('прошло');

  const myInput = document.querySelector('.input-coupons');

  // Получаем значение поля с кодом купона
  const couponCode = myInput.value;

  try {
    // Отправляем код купона на сервер
    let response = await fetch('coupons.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `code=${encodeURIComponent(couponCode)}`,
    });

    const text = await response.text(); // получаем ответ как текст
    console.log(text); // выводим ответ в консоль для отладки

    if (!response.ok) {
      throw new Error(`Ошибка HTTP: ${response.status}`);
    }

    // Парсим JSON-ответ
    let result = await response.json();

    console.log(result, 'result');

    // Проверяем, найден ли купон
    if (result.found) {
      console.log(`Купон действителен: ${result.code}`);
    } else {
      console.log('Купон не найден');
    }
  } catch (error) {
    console.error('Ошибка:', error);
  }
}

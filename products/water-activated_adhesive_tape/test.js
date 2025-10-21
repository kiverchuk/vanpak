const elementsCheckbox = document.querySelectorAll('.jq-checkbox');
const bottomCalculator = document.querySelector('.calculator__bottom');

elementsCheckbox.forEach((item) => {
  let isClickable = true;

  item.addEventListener('click', (e) => {
    if (!isClickable) return;

    bottomCalculator.style.display = 'none';

    console.log(item);
    isClickable = false;

    item.classList.toggle('checked');

    setTimeout(() => {
      isClickable = true;
    }, 300);
  });
});

const elementsType = document.querySelectorAll('.label-type');
elementsType.forEach((item) => {
  item.addEventListener('click', (e) => {
    bottomCalculator.style.display = 'none';
    if (!e.currentTarget.classList.contains('checked')) {
      elementsType.forEach((item) => {
        const radio = item.querySelector('.jq-radio');
        item.classList.remove('checked');
        radio.classList.remove('checked');
      });
      e.currentTarget.classList.add('checked');
      const radio = e.currentTarget.querySelector('.jq-radio');
      radio.classList.add('checked');
    }
  });
});

const radioDiamter = document.querySelectorAll('.radio-diamter');
radioDiamter.forEach((item) => {
  item.addEventListener('click', (e) => {
    bottomCalculator.style.display = 'none';
    if (!e.currentTarget.classList.contains('checked')) {
      radioDiamter.forEach((item) => {
        item.classList.remove('checked');
      });
      e.currentTarget.classList.add('checked');
    }
  });
});

const calculatorButton = document.querySelector('.calculator__submit');

const paramsRes = document.querySelector('#paramRes');
const addOptionRes = document.querySelector('#addOptionRes');
const resultPrice = document.querySelector('.calculator-results__price span');
const resultTotalPrice = document.querySelector('.calculator-results__total span');
const labelsCalculator = document.querySelectorAll('.label-calculator');

const wheelsParamObj = {
  mono: {
    16: { price: 48750 },
    17: { price: 48750 },
    18: { price: 51250 },
    19: { price: 53750 },
    20: { price: 57500 },
    21: { price: 62500 },
    22: { price: 66250 },
    23: { price: 75000 },
    24: { price: 80000 },
  },
  two: {
    16: { price: 72500 },
    17: { price: 72500 },
    18: { price: 76250 },
    19: { price: 80000 },
    20: { price: 85000 },
    21: { price: 88750 },
    22: { price: 91250 },
    23: { price: 101250 },
    24: { price: 107500 },
  },
  suv: {
    16: { price: 56250 },
    17: { price: 56250 },
    18: { price: 58750 },
    19: { price: 61250 },
    20: { price: 65000 },
    21: { price: 70000 },
    22: { price: 73750 },
    23: { price: 82500 },
    24: { price: 87500 },
  },
};

function formatNumber(num) {
  return num
    .toLocaleString('ru-RU', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
    .replace(/,/g, ' ');
}

calculatorButton.addEventListener('click', (e) => {
  e.preventDefault();
  let activeType = null;
  let activeDiameter = null;

  let textType = null;

  const dopArr = [];
  let dopPrice = 0;

  const optionDop = {
    'Сложное окрашивание': 8750,
    Полировка: 6250,
    Браширование: 6250,
  };

  elementsType.forEach((item) => {
    if (item.classList.contains('checked')) {
      activeType = item.getAttribute('data-type');
      let span = item.querySelector('span');
      textType = span.textContent;
    }
  });

  radioDiamter.forEach((item) => {
    if (item.classList.contains('checked')) {
      const input = item.querySelector('input');
      activeDiameter = input.value;
    }
  });

  labelsCalculator.forEach((item) => {
    const checkBox = item.querySelector('.jq-checkbox');
    if (checkBox.classList.contains('checked')) {
      dopArr.push(item.textContent.trim());
      dopPrice += optionDop[item.textContent.trim()];
    }
  });

  const price = Number(wheelsParamObj[activeType][activeDiameter].price);

  bottomCalculator.style.display = 'block';

  console.log(dopPrice);

  paramsRes.textContent = textType.trim() + ', ' + 'Диаметр: ' + activeDiameter;
  resultPrice.textContent = formatNumber(price + dopPrice);
  resultTotalPrice.textContent = formatNumber((price + dopPrice) * 4);
  addOptionRes.textContent = dopArr.length ? dopArr.join(', ') : '';

  setTimeout(() => {
    const modalLink = document.querySelector('a[href="#modal-forma"]');
    modalLink.click();
    setTimeout(() => {
      const textarea = document.querySelector('textarea');
      const paramsResEl = document.querySelector('#paramRes');
      textarea.value = `Выбранные параметры: ${paramsResEl.textContent}`;
    }, 50);
  }, 1200);
});

const cartBtn = document.querySelector('.cart-btn');
const cartBtns = document.querySelectorAll('.cart-btn');

const retrievedObjectString = localStorage.getItem('cartObj');
const retrievedObject = JSON.parse(retrievedObjectString);

const objCart = retrievedObjectString?.length ? retrievedObject : {};
onchangeCount();

const pageTitle = document.querySelector('.page-title');

if (pageTitle) {
  const priceElement = document.querySelectorAll('.price');

  priceElement.forEach((item) => {
    const num = item.textContent.replace(/\D/g, '');
    item.textContent = `от ${formattingNumber(num)} ₽`;
  });

  cartBtns.forEach((cartBtn, index) => {
    cartBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const slug = cartBtn.getAttribute('data-slug');
      objCart[slug] = objCart[slug] ? Number(objCart[slug]) + 1 : 1;
      localStorage.setItem('cartObj', JSON.stringify(objCart));

      onchangeCount();

      const modal = document.querySelector('#modal-cart');

      const imgModal = document.querySelector('.form-cart-product__img img');
      const titleModal = document.querySelector('.form-cart-product__title');
      const quantityModal = document.querySelector('.form-cart-product__qunatity');
      const priceModal = document.querySelector('.form-cart-product__price');
      const imgElement = document.querySelectorAll('.to-scale');
      const titleElement = document.querySelectorAll('.name');
      const priceElement = document.querySelectorAll('.price');

      // const resultString = priceElement.split("шт")[1].match(/\d+/g);;

      imgModal.src = imgElement[index].src;
      titleModal.textContent = titleElement[index].textContent;
      quantityModal.textContent = `1 шт`;
      priceModal.textContent = priceElement[index].textContent;

      modal.classList.add('open');
      modal.setAttribute('open', 'open');
      modal.removeAttribute('inert');
    });
  });
}

const btnLinkParam = document.querySelector('.btn-link');

if (btnLinkParam) {
  setTimeout(() => {
    const url = new URL(btnLinkParam.href);
    let urlParam = new URL(btnLinkParam);
    urlParam.searchParams.set('quantity', 1);
    btnLinkParam.href = urlParam.toString();
  }, 300);
}

if (!pageTitle && cartBtn) {
  cartBtn.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();

    // const artElement = document.querySelector('.art');
    // const articul = artElement.textContent.replace(/Артикул:/i, '').trim();
    const trElement = Array.from(document.querySelectorAll('tr')).find(tr => 
        tr.textContent.includes('Артикул')
    );
    const articul = trElement ? trElement.querySelector('td.bold').textContent.trim() : null;

    const numericInput = document.querySelector('input[inputmode="numeric"]');

    objCart[articul] = objCart[articul]
      ? Number(objCart[articul]) + Number(numericInput.value)
      : numericInput.value;
    localStorage.setItem('cartObj', JSON.stringify(objCart));

    onchangeCount();

    const modal = document.querySelector('#modal-cart');

    const imgModal = document.querySelector('.form-cart-product__img img');
    const titleModal = document.querySelector('.form-cart-product__title');
    const quantityModal = document.querySelector('.form-cart-product__qunatity');
    const priceModal = document.querySelector('.form-cart-product__price');
    const imgElement = document.querySelector('.swiper-slide img');
    const titleElement = document.querySelector('h1');
    const priceElement = document.querySelector('.price').textContent;

    imgModal.src = imgElement.src;
    titleModal.textContent = titleElement.textContent;
    quantityModal.textContent = `${numericInput.value} шт`;
    priceModal.textContent = `${priceElement}/шт`;

    modal.classList.add('open');
    modal.setAttribute('open', 'open');
    modal.removeAttribute('inert');
  });
}

function onchangeCount() {
  const numElement = document.querySelector('.num');
  let value = 0;
  for (let key in objCart) {
    value += Number(objCart[key]);
  }

  if (value > 0) {
    numElement.style.display = 'block';
  }

  numElement.textContent = value;
}

const btnLink = document.querySelector('.btn-link');
const numericInput = document.querySelector('input[inputmode="numeric"]');
const minusCount = document.querySelector('.minus');
const plusCount = document.querySelector('.plus');

if (minusCount) {
  minusCount.addEventListener('click', (e) => {
    const url = new URL(btnLink.href);
    url.searchParams.set('quantity', Number(numericInput.value) - 1);
    btnLink.href = url.toString();

    console.log('click');

    let urlParam = new URL(btnLinkParam);
    urlParam.searchParams.set('quantity', Number(numericInput.value) - 1);
    btnLinkParam.href = urlParam.toString();

    setTimeout(() => {
      onChangeGraduation();
    }, 0);
  });
}

if (plusCount) {
  plusCount.addEventListener('click', (e) => {
    const url = new URL(btnLink.href);
    url.searchParams.set('quantity', Number(numericInput.value) + 1);
    btnLink.href = url.toString();

    let urlParam = new URL(btnLinkParam);
    urlParam.searchParams.set('quantity', Number(numericInput.value) + 1);
    btnLinkParam.href = url.toString();

    setTimeout(() => {
      onChangeGraduation();
    }, 0);
  });
}

if (numericInput) {
  numericInput.addEventListener('input', (e) => {
    const url = new URL(btnLink.href);
    url.searchParams.set('quantity', e.target.value);
    btnLink.href = url.toString();

    let urlParam = new URL(btnLinkParam);
    urlParam.searchParams.set('quantity', e.target.value);
    btnLinkParam.href = url.toString();

    setTimeout(() => {
      onChangeGraduation();
    }, 0);
  });
}

const gratuationItems = document.querySelectorAll('.product-graduation__item');
gratuationItems.forEach((item) => {
  const spans = item.querySelectorAll('span');
  const currentPrice = spans[1].textContent.replace(/\D/g, '');
  spans[1].textContent = `${formattingNumber(currentPrice)} ₽ / шт`;

  item.addEventListener('click', (e) => {
    const spans = item.querySelectorAll('span');
    const currentValue = Number(spans[0].textContent);

    numericInput.value = currentValue;

    if (currentValue > 1) {
      minusCount.classList.remove('disabled');
    } else {
      minusCount.classList.add('disabled');
    }

    setTimeout(() => {
      onChangeGraduation();
    }, 0);
  });
});

function onChangeGraduation() {
  const items = document.querySelectorAll('.product-graduation__item');
  const price = document.querySelector('.price');
  const priceCurrentElement = document.querySelector('.price-current');

  items.forEach((item) => {
    item.classList.remove('active');
  });

  items.forEach((item, index) => {
    const spans = item.querySelectorAll('span');
    const currentValue = Number(spans[0].textContent);
    const currentPrice = spans[1].textContent.replace(/\D/g, '');
    const inputNum = document.querySelector('.input.input-num');
    const max = inputNum.getAttribute('data-max');

    let isBigger = true;

    if (items[index + 1]) {
      const spans2 = items[index + 1].querySelector('span');
      const currentValue2 = Number(spans2.textContent);

      if (Number(numericInput.value) >= currentValue2) {
        isBigger = false;
      }
    }

    if (Number(numericInput.value) >= currentValue && isBigger) {
      item.classList.add('active');

      console.log(pageTitle, 'pageTitle');

      if (pageTitle) {
        console.log('всё правильно');
        price.textContent = `от ${formattingNumber(currentPrice)} ₽`;
      } else {
        price.textContent = `${formattingNumber(currentPrice)} ₽`;
      }

      const orange = document.querySelectorAll('.orange');

      if (Number(numericInput.value) >= Number(max)) {
        priceCurrentElement.textContent = `Добавить в корзину ${max} шт на сумму ${formattingNumber(
          currentPrice * Number(max),
        )} ₽`;
      } else {
        priceCurrentElement.textContent = `Добавить в корзину ${
          numericInput.value
        } шт на сумму ${formattingNumber(currentPrice * Number(numericInput.value))} ₽`;
      }

      if (orange && orange.length) {
        priceCurrentElement.textContent = `отправить запрос на поставку ${numericInput.value} шт`;
      }
    }
  });
}

function formattingNumber(num) {
  return Number(num).toLocaleString('ru-RU');
}

function formattingString(str) {
  return Number(str.replace(/\s+/g, ''));
}

onChangeGraduation();

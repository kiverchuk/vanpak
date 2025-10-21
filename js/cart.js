$(document).ready(function () {
  initCart();
});

let checkFirst = true;

var initCart = function () {
  $('.cart-code').each(function () {
    var hold = $(this);
    var link = hold.find('.toggle');
    var inp = hold.find('input');

    link.on('click', function () {
      hold.addClass('open');
      inp.focus();
    });
  });

  $('.cart-basket').each(function () {
    var hold = $(this);
    var all = hold.find('.cart-basket-el').find('.check').find('input');
    var checkAll = hold.find('input.check-all');
    var linkDelete = hold.find('.actions').find('.action.delete');

    var _checkDelete = function () {
      if (hold.find('.cart-basket-el').find('.check').find('input:checked').length > 0) {
        linkDelete.removeClass('disabled');
      } else {
        linkDelete.addClass('disabled');
      }
    };

    _checkDelete();

    checkAll.on('change', function () {
      if ($(this).is(':checked')) {
        all.prop('checked', true);
      } else {
        all.prop('checked', false);
      }

      all.trigger('change');
    });

    all.on('change', function () {
      if (!$(this).is(':checked')) {
        checkAll.prop('checked', false);
      }
      _checkDelete();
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

    $.fn._delete = function () {
      var el = this;
      var dest = el.find('.cart-basket-deleted');
      var sec = 5000;
      var time;

      dest.find('.inner').css({
        '--time': sec + 'ms',
      });

      var _open = function () {
        el.addClass('deleted');
        dest.attr('open', true);
        dest.removeAttr('inert');
        setTimeout(function () {
          dest.addClass('open');
        }, 10);

        time = setTimeout(function () {
          el.remove();
          _checkDelete();
        }, sec);
      };

      var _close = function () {
        clearTimeout(time);
        if (hold.find('.cart-basket-el:has(.cart-basket-deleted.open)').length < 2) {
          _checkDelete();
        }

          const parrentElement = hold.find('.cart-basket-el:has(.cart-basket-deleted.open)');
          if (parrentElement && parrentElement.length > 0) {

            const input = parrentElement[0].querySelector('.j-prod-data');
            console.log(input);
            input.setAttribute('is-deleted',"0");

            const cdekCityCode = document.getElementById('cdek-city-code').value;
            getDeliveryPrices(cdekCityCode);

            setTimeout(() => {

              calculation()
            }, 1000)

          }


        dest.addClass('close');
        dest.removeAttr('open');
        dest.attr('inert', true);
        dest.removeClass('open close');
        el.removeClass('deleted');



      };

      _open();
      dest.find('.btn').on('click', function () {
        _close();
      });
    };

    $('.js_delete-submit').on('click', function () {
      _closeModal();

      hold.find('.cart-basket-el:not(.deleted):has(.check > input:checked)').each(function () {
        $(this)._delete();
      });
    });

    var elSingle;

    $('.cart-basket-el')
      .find('.delete')
      .on('click', function () {
        elSingle = $(this).closest('.cart-basket-el');
      });

    $('.js_delete-submit-single').on('click', function () {
      _closeModal();

      elSingle.each(function () {
        $(this)._delete();
      });
    });
  });
};

function maps() {
      console.log("maps");

  var selectedMap, deliveryMap;

  $(document).ready(function () {
    var element = $('.ymaps-2-1-79-map');

    if (element.length) {
      element.remove();
    }
  });

  $('.cart-section').each(function () {
    var hold = $(this);
    var map = hold.find('.map-size1');
    selectedMap = hold.find('.for-delivery-selected');
    deliveryMap = hold.find('.for-delivery-pickup');
    ymaps.ready(function () {
      var myMap = new ymaps.Map(
          map.get(0),
          {
            center: [55.751574, 37.573856],
            zoom: 9,
            controls: ['zoomControl'],
          },
          {
            searchControlProvider: 'yandex#search',
            suppressMapOpenBlock: true,
          },
        ),
        clusterer = new ymaps.Clusterer({
          preset: 'islands#redClusterIcons',
          clusterHideIconOnBalloonOpen: false,
          geoObjectHideIconOnBalloonOpen: false,
        });

      var searchControl = new ymaps.control.SearchControl({
        options: {
          size: 'small',
        },
      });

      myMap.controls.add(searchControl);

      var points = markers;
      geoObjects = [];

      var MyBalloonContentLayoutClass;

      for (var i = 0, len = points.length; i < len; i++) {
        var cloneList = $('.list-places > .clone-list').clone(true);
        var priceList = cloneList.find('.price').clone(true);

        var clone = $('.map-point1').clone(true);
        var price = clone.find('.price').clone(true);

        cloneList.removeClass('outtaHere');
        cloneList.find('.point-name').html(points[i].name);
        cloneList.find('.addr').html(points[i].address);
        cloneList.find('.msg').html(points[i].msg);
        cloneList.find('.workhours').html(points[i].hrs);
        //cloneList.find('.msg').append(priceList.html(points[i].price));

        $('.list-places').append(
          '<div class="el el-map-point" data-pointX="' +
            points[i].x +
            '" data-pointY="' +
            points[i].y +
            '" data-point-index="' +
            i +
            '">' +
            cloneList.html() +
            '</div>',
        );

        clone.removeClass('outtaHere');
        clone.find('.point-name').html(points[i].name);
        clone.find('.addr').html(points[i].address);
        clone.find('.msg').html(points[i].msg);
        clone.find('.workhours').html(points[i].hrs);
        clone.find('.msg').append(price.html(points[i].price));

        MyBalloonContentLayoutClass = ymaps.templateLayoutFactory.createClass(
          '<div class="map-point map-point1" data-pointX="' +
            points[i].x +
            '" data-pointY="' +
            points[i].y +
            '" data-point-index="' +
            i +
            '">' +
            clone.html() +
            '</div>',
        );
        geoObjects[i] = new ymaps.Placemark(
          [points[i].x, points[i].y],
          {},
          {
            balloonContentLayout: MyBalloonContentLayoutClass,
            preset: 'islands#redCircleDotIcon',
          },
        );
      }
      $('.list-places > .clone-list.outtaHere').remove();

      clusterer.add(geoObjects);
      myMap.geoObjects.add(clusterer);

      myMap.setBounds(clusterer.getBounds(), {
        checkZoomRange: true,
      });

      if (window.activeMarkerId) {
        $.each(markers, function (i, marker) {
          if (marker.id === window.activeMarkerId) {
            setCheckedMap({
              selectedMap: selectedMap,
              deliveryMap: deliveryMap,
              xCor: marker.x,
              yCor: marker.y,
              index: i,
            });
          }
        });
      }
    });

    selectedMap.hide();
    deliveryMap.show();

    const mapObj = JSON.parse(localStorage.getItem('map')) || null;

    if (mapObj && checkFirst) {
      const mapContainer2 = document.querySelector('.map-point-hor2');
      const mapContainer3 = document.querySelector('.for-delivery-pickup');
      mapContainer2.style.display = 'block';

      mapContainer3.style.visibility = 'hidden';
      mapContainer3.style.height = '0';

      setTimeout(() => {
        deliveryMap.hide();
        mapContainer3.style.visibility = 'visible';
        mapContainer3.style.height = 'auto';
      }, 1000);

      setTimeout(() => {
        console.log('ok1');
        setCheckedMap({
          selectedMap: selectedMap,
          deliveryMap: deliveryMap,
          xCor: mapObj.xCor,
          yCor: mapObj.yCor,
          index: mapObj.index,
        });
        checkFirst = false;
      }, 0);
    }

    $('html').on('click', '.grabHere', function (e) {
      var baloon = $(e.target).parents('.map-point1, .map-point2, .el-map-point');
      var xCor = +baloon.data('pointx');
      var yCor = +baloon.data('pointy');

      const myClode = document.querySelector('.ymaps-2-1-79-balloon__close');

      console.log(myClode, 'myClode');

      myClode.click();

      setCheckedMap({
        selectedMap: selectedMap,
        deliveryMap: deliveryMap,
        xCor: xCor,
        yCor: yCor,
        index: baloon.data('point-index'),
      });

      return false;
    });

    selectedMap
      .find('.btns .btn')
      .last()
      .on('click', function () {
        const panel = document.querySelector('.ymaps-2-1-79-islets_balloon_layout_panel');
        if (panel) {
          panel.style.display = 'none';
        }
        selectedMap.hide();
        deliveryMap.show();
        return false;
      });
  });

  function setCheckedMap(obj) {
    console.log(obj, 'setCheckedMap');
    const mapObj = JSON.parse(localStorage.getItem('map')) || null;
    localStorage.setItem(
      'map',
      JSON.stringify({
        xCor: obj.xCor,
        yCor: obj.yCor,
        index: obj.index,
      }),
    );

    const mapContainer2 = document.querySelector('.map-point-hor2');

    if (!checkFirst) {
      obj.selectedMap.find('.map-size3').remove();
      obj.selectedMap.find('.map-point').append($("<div class='map-size3'></div>"));
      var map = obj.selectedMap.find('.map-size3').get(0);
    } else {
      var map = $('.map-size3').get(0);
      const mapContainer2 = document.querySelector('.map-point-hor2');
      const mapContainer3 = document.querySelector('.for-delivery-pickup');
      mapContainer2.style.display = 'block';
      // mapContainer3.style.display = 'none';
    }

    console.log(map, 'pkkkk');
    console.log(obj);

    var myMap = new ymaps.Map(
        map,
        {
          center: [obj.xCor, obj.yCor],
          zoom: 16,
          controls: ['zoomControl'],
        },
        {
          searchControlProvider: 'yandex#search',
          suppressMapOpenBlock: true,
        },
      ),
      myPlacemark = new ymaps.Placemark(
        [obj.xCor, obj.yCor],
        {
          //balloonContentHeader: "Балун метки",
          //balloonContentBody: "Содержимое <em>балуна</em> метки",
          //balloonContentFooter: "Подвал",
          //hintContent: "Хинт метки"
        },
        {
          preset: 'islands#redDotIcon',
        },
      );

    console.log(myMap, 'myMap');

    myMap.geoObjects.add(myPlacemark);
    if (!checkFirst || !mapObj) {
      obj.selectedMap.show();
      obj.deliveryMap.hide();
      selectedMapInfoGenerate(obj.index, true);
    } else {
      const addr = mapContainer2.querySelector('.addr');
      const msg = mapContainer2.querySelector('.msg');
      const workhours = mapContainer2.querySelector('.workhours');
      const mapContent = JSON.parse(localStorage.getItem('mapContent')) || null;

      if (mapContent && mapContent?.address) {
        addr.textContent = mapContent.address;
        msg.textContent = mapContent.msg;
        workhours.textContent = mapContent.workhours;
      }
    }

    if (checkFirst) {
      checkFirst = false;
    }
  }

  function selectedMapInfoGenerate(i, point) {
    var price = selectedMap.find('.price').clone(true);
    if (!point) {
      selectedMap.find('.point-name').html(markers[i].name);
    }

    selectedMap.find('.addr').html(markers[i].address);
    selectedMap.find('.msg').html(markers[i].msg);
    selectedMap.find('.workhours').html(markers[i].hrs);
    selectedMap.find('.msg').append(price.html(markers[i].price));
    selectedMap.find('[name="marker_id"]').val(markers[i].id);

    console.log(markers[i],point, 'markers[i]');

    localStorage.setItem(
      'mapContent',
      JSON.stringify({
        code: markers[i].code,
        name: markers[i].name,
        
        address: markers[i].address,
        msg: markers[i].msg,
        workhours: markers[i].hrs,
      }),
    );
  }
}



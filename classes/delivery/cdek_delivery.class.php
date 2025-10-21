<?php 
require_once WWW_DIR.'/classes/delivery/cdek.class.php'; 
class cdek_deliveryDelivery extends CDEK
{
    private $calculated = false;
    public function isactive()
    {
        return (bool)$this->vars['ACTIVE'] == 1;
    }
    
    public function getPrice($cityId=null)
    {
        if (!$this->vars['PRICE']) {
            $senderCity = $this->getCitiesFromFile('Санкт-Петербург');
            $senderCity = $senderCity['@attributes']['CityCode'];
            $this->setSenderCityId($senderCity);
                  // //устанавливаем город-получатель
            // $reciverCity = $this->getCitiesFromFile($this->city);
            // $reciverCity = $reciverCity['@attributes']['CityCode'];
            // $this->setReceiverCityId($reciverCity);
            $reciverCity = '';
            if (strlen($cityId) <1) {
                $reciverCityTemp = $this->city;
  

                $q = "SELECT id FROM cities WHERE cityName LIKE ?s";
                $reciverCity = $this->db->getOne($q, $reciverCityTemp);
            } else {
                $reciverCity = $cityId;
            }
            if ($reciverCity) {
                $this->setReceiverCityId($reciverCity);
            }

            //устанавливаем дату планируемой отправки
            //устанавливаем дату планируемой отправки
            $this->setDateExecute( date("Y-m-d", time() + 86400) );
            
            $this->addTariffPriority('137'); //Посылка склад-дверь до 30 кг
            $this->addTariffPriority('233'); //Посылка склад-дверь до 50 кг

            
            //устанавливаем режим доставки
            //$calc->setModeDeliveryId($_REQUEST['modeId']);
            //добавляем места в отправление
            $this->addGoodsItemBySize($this->weight, $this->length, $this->width, $this->height);
            //$calc->addGoodsItemByVolume($_REQUEST['weight2'], $_REQUEST['volume2']);
            if ($this->calculate() === true) {
                $res = $this->getResult();
               
                //print_r($res);
                $this->vars['PRICE'] = $res['result']['price'];
                $this->vars['TIME'] = $res['result']['deliveryPeriodMin'].'-'.$res['result']['deliveryPeriodMax'] . ' '.declension($res['result']['deliveryPeriodMax'],array('день','дня','дней'));
            } else {
                $err = $this->getError();
                if( isset($err['error']) && !empty($err) ) {
                    $this->vars['PRICE'] = 'Не удалось рассчитать';
                }
            }
            $this->calculated = true;
        }
        $this->preparePrice();
        return $this->vars['PRICE'];
    }
    
    private function preparePrice()
    {
        if ($this->city == 'Санкт-Петербург' && $this->vars['PRICE']>0) {
            $this->vars['PRICE'] = 280;
        }
        if ($this->city == 'Москва' && $this->vars['PRICE']>0 && $this->weight <=1) {
            $this->vars['PRICE'] = 400;
        }
        
        if (defined('SALE99') && SALE99 && $this->vars['PRICE']>0 && $this->vars['PAYMENT_ID'] == 1) {
            if (!$this->vars['OLD_PRICE'])$this->vars['OLD_PRICE'] = $this->vars['PRICE'];
            $this->vars['PRICE'] = 99;
        }
       
        return $this->vars['PRICE'];
    }
    
    public function getVar($name)
    {
        return $this->vars[$name];
    }
    public function getPriceText()
    {
        if (!$this->calculated) $this->getPrice();
        
        return ($this->vars['PRICE']>0)?$this->vars['PRICE']. ' руб':"Не удалось рассчитать";
    }
    public function getType()
    {
        return $this->vars['TYPE'];
    }
    
    public function getName()
    {
        return $this->vars['NAME'];
    }
    
    public function getDeliveryTime()
    {
        if (!$this->calculated) $this->getPrice();
        return ($this->vars['TIME'])?$this->vars['TIME']:'';
    }
    
    public function getStores()
    {
        return 0;
    }
}
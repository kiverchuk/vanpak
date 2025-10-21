<?php 
require_once WWW_DIR.'/classes/delivery/cdek.class.php'; 
class cdek_pvzDelivery extends CDEK
{
    private $calculated = false;
    public function isactive()
    {
        return (bool)$this->vars['ACTIVE'] == 1;
    }
    
    public function getPrice($cityId = null)
    {
        if (!$this->calculated) {
            $senderCity = $this->getCitiesFromFile('Санкт-Петербург');
            $senderCity = $senderCity['@attributes']['CityCode'];
            $this->setSenderCityId($senderCity);
            if ($cityId == null) {
                //устанавливаем город-получатель
                $reciverCity = $this->getCitiesFromFile($this->city);
                $reciverCity = $reciverCity['@attributes']['CityCode'];
            } else {
                $reciverCity = $cityId;
            }
            $this->setReceiverCityId($reciverCity);
            //устанавливаем дату планируемой отправки
            $this->setDateExecute( date("Y-m-d", time() + 86400) );
            
            $this->addTariffPriority('136'); //Посылка склад-склад до 30 кг
            $this->addTariffPriority('234'); //Посылка склад-склад до 50 кг

            
            
            //устанавливаем режим доставки
            //$calc->setModeDeliveryId($_REQUEST['modeId']);
            //добавляем места в отправление
            $this->addGoodsItemBySize($this->weight, $this->length, $this->width, $this->height);
            //$calc->addGoodsItemByVolume($_REQUEST['weight2'], $_REQUEST['volume2']);
            if ($this->calculate() === true) {
                $res = $this->getResult();
                if (!$res) {


                    $this->vars['PRICE'] = 'Не удалось рассчитать';
                    $this->error = 'Не удалось рассчитать доставку';
                } else {
                    $this->vars['PRICE'] = $res['result']['price'];
                    $this->vars['TIME'] = $res['result']['deliveryPeriodMin'].'-'.$res['result']['deliveryPeriodMax']  . ' '.declension($res['result']['deliveryPeriodMax'],array('день','дня','дней'));
                }
            } else {
                $err = $this->getError();
                $this->error = 'Не удалось рассчитать доставку';
                $this->vars['PRICE'] = 'Не удалось рассчитать';
            }
            $this->calculated = true;
        }
        $this->preparePrice();
        return $this->vars['PRICE'];
    }
    private function preparePrice()
    {
        if ($this->city == 'Санкт-Петербург' && $this->vars['PRICE']>0) {
            $this->vars['PRICE'] = 250;
        }
        
        if ($this->city == 'Москва' && $this->vars['PRICE']>0 && $this->weight <=1) {
            $this->vars['PRICE'] = 250;
        }
        
        if (defined('SALE99') && SALE99 && $this->vars['PRICE']>0 && $this->vars['PAYMENT_ID'] == 1) {
            if (!$this->vars['OLD_PRICE'])$this->vars['OLD_PRICE'] = $this->vars['PRICE'];
            $this->vars['PRICE'] = 99;
        }
         
        return $this->vars['PRICE'];
    }
    public function getPriceText()
    {
        if (!$this->calculated) $this->getPrice();
        if ($this->error) {
            return 'Не удалось рассчитать';
        }
        return ($this->vars['PRICE']>0)?$this->vars['PRICE']. ' руб':(($this->error)?"Не удалось рассчитать":"Бесплатно");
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
<?php 
class CDEK
{
    protected $vars = null;
    protected $city = null;
    protected $weight = null;
    //версия модуля
    private $version = "1.0";
    //url для получения данных по отправке
    protected $jsonUrl = 'http://api.cdek.ru/calculator/calculate_price_by_json.php';
    protected $newOrderUrl = 'https://integration.cdek.ru/new_orders.php';
    protected $MAP_POINTS_FILE = '';
    //TEST
   // protected $integrationAccount = '56af97bf483217e4ab642e202fadb06e';
    //protected $integrationAccountPasswd = '626777fbcecb57c10fd3229cd4585cff';
    //PROD
    protected $integrationAccount = 'pisCYfUVBqq9G31v2KA6guYe6VWc81AS';
    protected $integrationAccountPasswd = 'YHbcaWdsXeB9YQixnedvMMLn22r2AoZ5';
    protected $height = 10;
    protected $length = 10;
    protected $width = 10;
    //авторизация ИМ
    private $authLogin;
    private $authPassword;
    
    //id города-отправителя
    protected $senderCityId;
    //id города-получателя
    protected $receiverCityId;
    //id тарифа
    protected $tariffId;
    //id способа доставки (склад-склад, склад-дверь)
    protected $modeId;
    //массив мест отправления
    protected $goodsList;
    //массив id тарифов
    protected $tariffList;
    //результат расчёта стоимости отправления ИМ
    protected $result;
    //результат в случае ошибочного расчёта
    protected $error = null;
    //планируемая дата заказа
    protected $dateExecute;
    
    /**
     * конструктор
     */
    
    public function __construct($delivery,$city,$weight,$db)
    {
        $delivery['PRICE'] = null;
        $this->db = $db;
        $this->vars = $delivery;
        $this->city = $city;
        $this->weight = $weight;
        $this->dateExecute = date('Y-m-d');
        $this->MAP_POINTS_FILE = dirname(__FILE__).'/cdek/citiesCdeck.json';
        if(!file_exists($this->MAP_POINTS_FILE)) {
            $this->createFileWithMapsCities();
        }
    }
    
    public function setVar($name,$val)
    {
        $this->vars[$name] = $val;
    }
    
    public function getVar($name)
    {
        return @$this->vars[$name];
    }
    
    public function writeToFile($data)
    {

        file_put_contents($this->MAP_POINTS_FILE, json_encode($data));
    
    }
    public function getCitiesForMap()
    {
        
        $cities = simplexml_load_file('https://integration.cdek.ru/pvzlist.php') or die("Error: Cannot create object");
    
        $citiesOnMap = array();
        foreach ($cities->{'Pvz'} as $city) {
    
            $cityName = $city->attributes();
            $cityName = $cityName['City'];
    
            if ($cityName) {
                $citiesOnMap["$cityName"] = $city->attributes();
            }
        }
        return $citiesOnMap;
    
    }
    
    public function createFileWithMapsCities()
    {
        @unlink($this->MAP_POINTS_FILE);
        $data = $this->getCitiesForMap();
        if (!empty($data)) {
            $ans = $this->writeToFile($data);
            if ($ans) return $ans;
        }
    }
    public function getCity()
    {
        return $this->city;
    }
    public function getCitiesFromFile($city)
    {
        if (file_exists($this->MAP_POINTS_FILE)) {
            $cities = file_get_contents($this->MAP_POINTS_FILE);
            $cities = json_decode($cities, true);
            if (!isset($cities[$city])) return false;
            $city_in_file = $cities[$city];
            if ($city_in_file) {
                return $city_in_file;
            }
            return false;
        } else {
            $this->createFileWithMapsCities();
            return $this->getCitiesFromFile($city);
        }
    }
    
    public function isactive()
    {
        return (bool)$this->vars['ACTIVE'] == 1;
    }
    public function getId()
    {
        return $this->vars['ID'];
    }
    public function getPrice()
    {
        return $this->vars['PRICE'];
    }
    public function getPriceText()
    {
        return ($this->vars['PRICE']>0)?$this->vars['PRICE']:"Бесплатно";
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
        return ($this->vars['TIME']!='')?$this->vars['TIME']:'';
    }
    
    public function getStores()
    {
        return 0;
    }
    
   
    /**
     * Установка планируемой даты отправки
     *
     * @param string $date дата планируемой отправки, например '2012-06-25'
     */
    public function setDateExecute($date) {
        $this->dateExecute = date($date);
    }
    
    /**
     * Авторизация ИМ
     *
     * @param string $authLogin логин
     * @param string $authPassword пароль
     */
    public function setAuth($authLogin, $authPassword) {
        $this->authLogin = $authLogin;
        $this->authPassword = $authPassword;
    }
    
    /**
     * Защифрованный пароль для передачи на сервер
     *
     * @return string
     */
    private function _getSecureAuthPassword() {
        return md5($this->dateExecute . '&' . $this->authPassword);
    }
    
    /**
     * Город-отправитель
     *
     * @param int $id города
     */
    public function setSenderCityId($id) {
        $id = (int) $id;
        if($id == 0) {
            throw new Exception("Неправильно задан город-отправитель.");
        }
        $this->senderCityId = $id;
    }
    
    /**
     * Город-получатель
     *
     * @param int $id города
     */
    public function setReceiverCityId($id) {
        $id = (int) $id;
        if($id == 0) {
            //throw new Exception("Неправильно задан город-получатель.");
            $this->error = 1;
        }
        $this->receiverCityId = $id;
    }
    
    /**
     * Устанавливаем тариф
     *
     * @param int $id тарифа
     */
    public function setTariffId($id) {
        $id = (int) $id;
        if($id == 0) {
            throw new Exception("Неправильно задан тариф.");
        }
        $this->tariffId = $id;
    }
    
    /**
     * Устанавливаем режим доставки (дверь-дверь=1, дверь-склад=2, склад-дверь=3, склад-склад=4)
     *
     * @param int $id режим доставки
     */
    public function setModeDeliveryId($id) {
        $id = (int) $id;
        if(!in_array($id, array(1,2,3,4))) {
            //throw new Exception("Неправильно задан режим доставки.");
            $this->error = 1;
        }
        $this->modeId = $id;
    }
    
    /**
     * Добавление места в отправлении
     *
     * @param int $weight вес, килограммы
     * @param int $length длина, сантиметры
     * @param int $width ширина, сантиметры
     * @param int $height высота, сантиметры
     */
    public function addGoodsItemBySize($weight, $length, $width, $height) {
        //проверка веса
        $weight = (float) $weight;
        if($weight == 0.00) {
            //throw new Exception("Неправильно задан вес места № " . (count($this->getGoodslist())+1) . ".");
            $this->error = 1;
        }
        //проверка остальных величин
        $paramsItem = array("длина" 	=> $length,
                "ширина" 	=> $width,
                "высота" 	=> $height);
        foreach($paramsItem as $k=>$param) {
            $param = (int) $param;
            if($param==0) {
                //throw new Exception("Неправильно задан параметр '" . $k . "' места № " . (count($this->getGoodslist())+1) . ".");
                $this->error = 1;
            }
        }
        $this->goodsList[] = array( 'weight' 	=> $weight,
                'length' 	=> $length,
                'width' 	=> $width,
                'height' 	=> $height);
    }
    
    /**
     * Добавление места в отправлении по объёму (куб.метры)
     *
     * @param int $weight вес, килограммы
     * @param int $volume объёмный вес, метры кубические (А * В * С)
     */
    public function addGoodsItemByVolume($weight, $volume) {
        $paramsItem = array("вес" 			=> $weight,
                "объёмный вес" 	=> $volume);
        foreach($paramsItem as $k=>$param) {
            $param = (float) $param;
            if($param == 0.00) {
                //throw new Exception("Неправильно задан параметр '" . $k . "' места № " . (count($this->getGoodslist())+1) . ".");
                $this->error = 1;
            }
        }
        $this->goodsList[] = array( 'weight' 	=> $weight,
                'volume'	=> $volume );
    }
    
    /**
     * Получение массива мест отправления
     *
     * @return array
     */
    public function getGoodslist() {
        if(!isset($this->goodsList)) {
            return NULL;
        }
        return $this->goodsList;
    }
    
    /**
     * добавление тарифа в список тарифов с приоритетами
     *
     * @param int $id тариф
     * @param int $priority default false приоритет
     */
    public function addTariffPriority($id, $priority = 0) {
        $id = (int) $id;
        if($id == 0) {
//            throw new Exception("Неправильно задан id тарифа.");
            $this->error = 1;
        }
        $priority = ($priority > 0) ? $priority : count($this->tariffList)+1;
        $this->tariffList[] = array( 'priority' => $priority,
                'id' 		=> $id);
    }
    
    /**
     * Получение массива заданных тарифов
     *
     * @return array
     */
    private function _getTariffList() {
        if(!isset($this->tariffList)) {
            return NULL;
        }
        return $this->tariffList;
    }
    
    /**
     * Выполнение POST-запроса на сервер для получения данных
     * по запрашиваемым параметрам.
     *
     *
     */
    private function _getRemoteData($data) {
        $data_string = json_encode($data);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->jsonUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json')
        );
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $result = curl_exec($ch);
        // file_put_contents('/home/admin/web/tmelectronics.ru/public_html/classes/delivery/cdek/log.log',  $this->jsonUrl.$data_string .$result);
        curl_close($ch);

        return json_decode($result, true);
    }
    
    private function _sendRequest($xml,$url='')
    {
         $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, ($url != '')?$url:$this->newOrderUrl);
        curl_setopt($ch, CURLOPT_POSTFIELDS,"xml_request=" . $xml);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 300);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
    
    
    
    /**
     * Расчет стоимости доставки
     *
     * @return bool
     */
    public function calculate() {
        //формируем массив для отправки curl-post-запроса
        //передаём только явно заданные параметры, установленные ИМ
        //всю проверку и обработку будем делать на стороне сервера
        $data = array();
        //получение всех свойств текущего объекта не работает, т.к. у нас свойства private
        //поэтому определим массив $data явно
        //проверяем на установленную переменную и не-NULL-значение
    
        //версия модуля
        isset($this->version) ? $data['version'] = $this->version : '';
        //дата планируемой доставки, если не установлено, берётся сегодняшний день
        $data['dateExecute'] = $this->dateExecute;
        //авторизация: логин
        $data['authLogin'] = $this->integrationAccount;
        //авторизация: пароль
        $data['secure'] = $this->integrationAccountPasswd;
        //город-отправитель
        isset($this->senderCityId) ? $data['senderCityId'] = $this->senderCityId : '';
        //город-получатель
        isset($this->receiverCityId) ? $data['receiverCityId'] = $this->receiverCityId : '';
       // $data['receiverCityId'] =  "1950";

        //выбранный тариф
        isset($this->tariffId) ? $data['tariffId'] = $this->tariffId : '';
        //список тарифов с приоритетами
        ( isset($this->tariffList)  ) ? $data['tariffList'] = $this->tariffList : '';
        //режим доставки
        isset($this->modeId) ? $data['modeId'] = $this->modeId : '';
    
        //список мест
        if( isset($this->goodsList) ) {
            foreach ($this->goodsList as $idGoods => $goods) {
                $data['goods'][$idGoods] = array();
                //вес
                (isset($goods['weight']) && $goods['weight'] <> '' && $goods['weight'] > 0.00) ? $data['goods'][$idGoods]['weight'] = $goods['weight'] : '';
                //длина
                (isset($goods['length']) && $goods['length'] <> '' && $goods['length'] > 0) ? $data['goods'][$idGoods]['length'] = $goods['length'] : '';
                //ширина
                (isset($goods['width']) && $goods['width'] <> '' && $goods['width'] > 0) ? $data['goods'][$idGoods]['width'] = $goods['width'] : '';
                //высота
                (isset($goods['height']) && $goods['height'] <> '' && $goods['height'] > 0) ? $data['goods'][$idGoods]['height'] = $goods['height'] : '';
                //объемный вес (куб.м)
                (isset($goods['volume']) && $goods['volume'] <> '' && $goods['volume'] > 0.00) ? $data['goods'][$idGoods]['volume'] = $goods['volume'] : '';
    
            }
        }
        //проверка на подключние библиотеки curl
        if(!extension_loaded('curl')) {
            //throw new Exception("Не подключена библиотека CURL");
            $this->error = 1;
        }
        $response = $this->_getRemoteData($data);
    
        if( isset($response['result']) && !empty($response['result']) ) {
            $this->result = $response;
            return true;
        } else {
            $this->error = $response;
            return false;
        }
    
        //return (isset($response['result']) && (!empty($response['result']))) ? true : false;
        //результат
        //$result = ($this->getResponse());
        //return $result;
    }
    
    /**
     * Получить результаты подсчета
     *
     * @return array
     */
    public function getResult() {
        return $this->result;
    }
    
    /**
     * получить код и текст ошибки
     *
     * @return object
     */
    public function getError() {
        return $this->error;
    }
    
    public function addOrder()
    {
       $xml = $this->makeAddXml($this->vars);
       $response = $this->_sendRequest($xml);
       return $response;
    }

        public function checkOrderStatus($orders=[])
    {
       $xml = $this->makeCheckOrderStatusXml($orders);
       $response = $this->_sendRequest($xml,'https://integration.cdek.ru/status_report_h.php');
       return $response;
    }

    public function delOrder()
    {
        $xml = $this->makeDelXml($this->vars['id']);
        $response = $this->_sendRequest($xml,'https://integration.cdek.ru/delete_orders.php');
        return $response;
    }
       
    public function printOrder($date,$dispatchNumber)
    {
        $xml = $this->makePrintXml($date,$dispatchNumber);
        $response = $this->_sendRequest($xml,'https://integration.cdek.ru/orders_print.php');
        return $response;
    }
    
    private function makeDelXml($id)
    {
        $date = date("Y-m-d")."T".date("H:i:s");
        $secure = md5($date.'&'.$this->integrationAccountPasswd);
       /*
         <DeleteRequest ​
        Number="236" Date="2010-10-14" Account=”abc123” Secure=”abcd1234” OrderCount=”2”>
        <Order Number="5403"​
        ​
        />
        <Order ​
        Number="5404"​
        />
        </DeleteRequest>
        */
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <DeleteRequest Date="'.$date.'" Number="'.$id.'" Account="'.$this->integrationAccount.'" Secure="'.$secure.'" OrderCount="1" CopyCount="2">
            <Order Number="'.$id.'" />
            </OrdersPrint>';
        // file_put_contents('/home/admin/web/tmelectronics.ru/public_html/rest/testPrintLog.log', $xml."\r\n",FILE_APPEND);
        return $xml;
    }
    
    
    private function makePrintXml($date,$id)
    {
        $date = date("Y-m-d")."T".date("H:i:s");
        $secure = md5($date.'&'.$this->integrationAccountPasswd);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
        <OrdersPrint Date="'.$date.'" Account="'.$this->integrationAccount.'" Secure="'.$secure.'" OrderCount="1" CopyCount="2">
        <Order DispatchNumber="'.$id.'" />
        </OrdersPrint>';
        return $xml;
    }
    private function makeCheckOrderStatusXml($orders)
    {
        $date = date("Y-m-d")."T".date("H:i:s");
        $secure = md5($date.'&'.$this->integrationAccountPasswd);

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
        <StatusReport Account="'.$this->integrationAccount.'" Date="'.$date.'" Secure="'.$secure.'" ShowHistory="0" ShowReturnOrder="1" ShowReturnOrderHistory="0" >';
        foreach ($orders as $key => $order) {
           $xml .= '<Order DispatchNumber="'.$order['sdek_dispatch_number'].'"/>';
        }
    
        $xml .='</StatusReport>';
            return $xml;
    }
    private function makeAddXml($vars)
    {
        $date = date("Y-m-d")."T".date("H:i:s");
        $secure = md5($date.'&'.$this->integrationAccountPasswd);
        $recCityName = "";
        $recCityCode = "";
        $sendCityCode = "";
        $recPostalCode = "";


        if (isset($vars['sendCityCode']) && $vars['sendCityCode'] && $vars['sendCityCode'] != "") {
            $sendCityCode = $vars['sendCityCode'];

        }else{
            $cityData = $this->getCitiesFromFile($vars['senderCity']);
            $cityData = array_pop($cityData);
            $sendCityCode = $cityData['CityCode'];
        }


        if (isset($vars['recCityCode']) && $vars['recCityCode'] && $vars['recCityCode'] != "") {
            $recCityCode = $vars['recCityCode'];


        }

        if (isset($vars['recCityName']) && $vars['recCityName'] && $vars['recCityName'] != "") {
            $recCityName = $vars['recCityName'];
        }

        if (isset($vars['postalCode']) && $vars['postalCode'] && $vars['postalCode'] != "") {
            $recPostalCode = $vars['postalCode'];

        }
        $fio = str_replace('"', "", $vars['fio']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <DeliveryRequest 
                    Number="'.(isset($vars['shipmentId'])?$vars['shipmentId']:$vars['orderId']).'" 
                    Date="'.$date.'" 
                    Account="'.$this->integrationAccount.'" 
                    Secure="'.$secure.'" 
                    OrderCount="1">
                <Order 
                        Number="'.$vars['orderId'].'" 
                        SendCityCode="'.$sendCityCode.'" '.
                        'RecCityCode="'.$recCityCode.'" '.
                        'RecCityName="'.$recCityName.'" '.
                        'RecCityPostCode="'.$recPostalCode.'" '.
                        'RecipientName="'.$fio.'" 
                        Phone="'.$vars['phone'].'" 
                        TariffTypeCode="'.$vars['tariffId'].'" 
                        DeliveryRecipientCost="'.$vars['additionalCost'].'" 
                        Comment="'.$vars['comments'].'"
                        SellerName="TMElectronics">
                    <Address Street="'.$vars['street'].'" House="'.$vars['house'].'" Flat="'.$vars['room'].'" '.(($vars['PvzCode'])?'PvzCode="'.$vars['PvzCode'].'"':'').'/>
                    <Package Number="'.$vars['orderId'].'" BarCode="'.$vars['orderId'].'" Weight="'.$this->weight.'">';
        if (isset($vars['Call'])) {
            $recCityName = "";

            // if (isset($vars['Call']['SendCityCode']) && $$vars['Call']['SendCityCode']!="") {

            //     $recCity = $this->getCitiesFromFile($vars['Call']['SendCityCode']);
            //     $recCityName = array_pop($recCity);
            //     $recCityName = $recCityName['CityCode'];
            // }
            $xml .='
                    <CallCourier>';
            $xml .='
                    <Call 
                Date="'.$vars['Call']['Date'].'"
                TimeBeg="'.$vars['Call']['TimeBeg'].'"
                TimeEnd="'.$vars['Call']['TimeEnd'].'"
                SendCityCode="'.$recCityName.'"
                SendPhone="'.$vars['Call']['SendPhone'].'"
                Comment="'.$vars['Call']['Comment'].'"
                SenderName="'.$vars['Call']['SenderName'].'"
                >';
            $xml .='<SendAddress 
                Street="'.$vars['Call']['Address']['Street'].'"
                House="'.$vars['Call']['Address']['House'].'"
                Flat="'.$vars['Call']['Address']['Flat'].'"
                />
                </Call>
                    ';
            
            $xml .='
                </CallCourier>';
        }
                    foreach ($vars['ITEMS'] as $itemVars) {
                        $xml .= '<Item WareKey="'.$itemVars['sku'].'" Cost="'.$itemVars['cost'].'" Payment="'.$itemVars['postPayment'].'" Weight="'.$itemVars['weight'].'" Amount="'.$itemVars['count'].'" Comment="'.$itemVars['comment'].'" />'."\n";
                    }
                    $xml .='</Package>
                </Order>
        </DeliveryRequest>';
        //if ($_SERVER['REMOTE_ADDR'] == '5.77.5.203') {
          //  echo $xml;
            //die();
        //}
                    ob_start();
                    print_r($xml);
                    $str = ob_get_contents();
                    ob_end_clean();
                    $fp = fopen('orderprint.log','a+');
                    fwrite($fp,"\n\nXML REQUEST\n\n".$str."\n\n\n\n");
                    fclose($fp);
        return $xml;
    }
}


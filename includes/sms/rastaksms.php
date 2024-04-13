<?php
function send_sms_rastaksms($toNum = [], $patternID = 4, $data = []) {
    ini_set("soap.wsdl_cache_enabled", "0");
    $soap = new SoapClient("http://panel.rastaksms.ir/wbs/send.php?wsdl");
    $soap->token = "be610e83722bb117e3c67544838762580f9ec21d";
    $soap->fromNum = '+9890000430';
    $soap->toNum = $toNum;
    $soap->patternID = $patternID;
    $soap->Content = json_encode($data, JSON_UNESCAPED_UNICODE);
    $soap->Type = 0;
    $array = $soap->SendSMSByPattern($soap->fromNum, $soap->toNum, $soap->Content, $soap->patternID, $soap->Type, $soap->token);
    return $array;
}

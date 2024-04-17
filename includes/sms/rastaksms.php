<?php
function send_sms_rastaksms($toNum = [], $patternID = 7, $option_data = []) {
    ini_set("soap.wsdl_cache_enabled", "0");
    $soap = new SoapClient("http://panel.rastaksms.ir/wbs/send.php?wsdl");
    $soap->token = "a7dd25e854cc5344260ed0c06e8634efc013cd63";
    $soap->fromNum = '+9890000430';
    $soap->toNum = $toNum;
    $soap->patternID = $patternID;
    $soap->Content = json_encode($option_data, JSON_UNESCAPED_UNICODE);
    $soap->Type = 0;
    $array = $soap->SendSMSByPattern($soap->fromNum, $soap->toNum, $soap->Content, $soap->patternID, $soap->Type, $soap->token);
    return $array;
}

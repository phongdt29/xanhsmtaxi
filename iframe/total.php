<?php
    $total_km = $_POST['total_km']  ?? 0;
    $type = $_POST['type']  ?? '4 chỗ';
    $price = $_POST['price']  ?? 0;
    $totalKmLimit  = 30;
    if(isMobile()){
        $total_km = $total_km;
    }

    if($type == '4 chỗ'){
        $priceStart = 12000;
        $price = 15000;
        $priceNext = 12000;
    }elseif($type == '7 chỗ'){
        $priceStart = 15000;
        $price = 19000;
        $priceNext = 15000;
    }elseif($type == '16 chỗ'){
        $priceStart = 20000;
        $price = 25000;
        $priceNext = 20000;
    }elseif($type == 'Xe máy'){
        $totalKmLimit  = 2;
        $priceStart = 17000;
        $price = 7500;
        $priceNext = 6000;
    }

    if($total_km <= $totalKmLimit){
        $total = $total_km * $price;
    }else{
        $total = ($totalKmLimit * $price)+ ($total_km - $totalKmLimit) * $priceNext;

    }

    $total = $priceStart + $total;
    
    if($type == 'Xe máy'){
        $result = 'Giá tiền bắt đầu : '.number_format($priceStart).' vnđ
                <br/> Đơn giá : '.number_format($price).' vnđ / km
                <br/> Quảng đường : '.$total_km.' km
                <br/> Tổng số tiền đặt xe tạm tính là: ' . number_format($total) . ' vnđ' ;    
    }else{
        $result = 'Giá tiền mở cửa : '.number_format($priceStart).' vnđ
                <br/> Đơn giá : '.number_format($price).' vnđ / km
                <br/> Quảng đường : '.$total_km.' km
                <br/> Tổng số tiền đặt xe tạm tính là: ' . number_format($total) . ' vnđ' ;
    }

    

    $data = array('status' => 1, 'total' => $result);

    echo json_encode($data); die;

    function isMobile() {
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }
?>
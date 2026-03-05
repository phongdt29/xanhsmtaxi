<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <title>Taxi Tiền Giang Mỹ Tho | taxixanhsm.net</title>

    <link href="assets/css/bootstrap-grid.css" rel="stylesheet">
    <link href="assets/css/font-awesome.css" rel="stylesheet">
    <link href="assets/css/swiper.css" rel="stylesheet">
    <link href="assets/css/swipebox.css" rel="stylesheet">
    <link href="assets/css/zoomslider.css" rel="stylesheet">
    <link href="assets/css/style.css?v=03" rel="stylesheet">
    <link href="assets/css/button.css?v=03" rel="stylesheet">
    <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">

    <link href="https://fonts.googleapis.com/css?family=Fira+Sans+Condensed:700,800%7COpen+Sans:400,600,700"
        rel="stylesheet">

    <script type="text/javascript" src="assets/js/modernizr-2.6.2.min.js"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD4yvVMFAVKlzfWceJ3fLUmUGOPjGbVwLU&libraries=places&region=VN"></script>
	<!-- Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-RVGFYJPR0X"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	  gtag('config', 'G-RVGFYJPR0X'); // Replace with your GA4 Measurement ID
	</script>
</head>

<body>

    

    
    
    <div id="homepage-block-3" data-zs-speed="12000" data-zs-interval="7000" data-zs-bullets="false"
        data-zs-switchSpeed="4000" data-zs-src='["assets/images/_homepage-3-2-bg.webp", "assets/images/_homepage-3-bg0.jpg"]'>
        <div class="container">
    
            <section class="form-taxi-short">
                <div class="container">
                    <form id="form-register" class="form-validate">
                        <h3 class="aligncenter">App đặt <span class="yellow">xe Taxi trên điện thoại thông minh</span></h3>
                        <div class="menu-types">
                            <a href="#" data-value="Xe máy"  onclick="calculateDistance()" class="car-select-0 type-0">Xe máy</a>
                            <a href="#" data-value="4 chỗ"  onclick="calculateDistance()" class="car-select-1 type-1 active">4 chỗ</a>
                            <a href="#" data-value="7 chỗ" onclick="calculateDistance()"  class="car-select-2 type-2">7 chỗ</a>
                            <a href="#" data-value="16 chỗ" onclick="calculateDistance()"  class="car-select-4 type-4">16 chỗ</a>

                            <input type="hidden" id="type"  name="type-value" class="type-value ajaxField" value="4 chỗ">
                        </div>
                        <div class="row form-with-labels">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" onchange="calculateDistance()"  id="origin-input" name="from" value="" placeholder="Điểm đi..."
                                        class="ajaxField required"><span class="fa fa-map-marker"></span>
                                    
                                </div>
                                <p class="error-mess" id="origin-input-mess"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" onchange="calculateDistance()" id="destination-input" name="to" value="" placeholder="Điểm đến..." class="ajaxField"><span
                                        class="fa fa-map-marker"></span>
                                    
                                </div>
                                <p class="error-mess" id="destination-input-mess"></p>
                            </div>
                        </div>
                        <div class="row form-with-labels">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" id="phone" name="phone" value="" placeholder="Số điện thoại"
                                        class="ajaxField required"><span class="fa fa-phone"></span>
                                </div>
                                <p class="error-mess" id="phone-mess"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" id="date" name="date" value="" placeholder="Ngày và giờ đặt xe"
                                        class="ajaxField"><span class="fa fa-calendar"></span>
                                </div>
                                <p class="error-mess" id="date-mess"></p>
                            </div>
                        </div>
                        <div class="row form-with-labels">
                            <p class="yellow" style="font-weight: bold" id="total"></p>
                            <div id="result"></div>
                        </div>

                        
                        <input type="hidden" id="input_total" name="type" value="" class="ajaxField">
                        <input type="button" onclick="register()" value="Đặt xe" class="btn btn-lg btn-yellow aligncenter">
                        <input type="hidden" id="type" name="type" value="2" class="ajaxField">
                    </form>
                </div>
            </section>
    
        </div>
    </div>

    <script>var base_href = '/';</script>
    <script type="text/javascript" src="assets/js/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <script type="text/javascript" src="assets/js/plugins.min.js"></script>

    <!-- <script src="assets/js/map-style.js"></script> -->
 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.4/axios.min.js"></script>

    <script type="text/javascript" src="assets/js/scripts.js"></script>
    <script>



        // Khởi tạo ô tìm kiếm cho điểm xuất phát và điểm đến
        var originInput = document.getElementById('origin-input');
        var destinationInput = document.getElementById('destination-input');
        var originAutocomplete = new google.maps.places.Autocomplete(originInput);
        var destinationAutocomplete = new google.maps.places.Autocomplete(destinationInput);

        // Tạo đối tượng dịch vụ chỉ đường
        // var directionsService = new google.maps.DirectionsService();

        // // Thiết lập sự kiện khi người dùng chọn một địa điểm từ ô tìm kiếm
        // originAutocomplete.addListener('place_changed', calculateDistance);
        // destinationAutocomplete.addListener('place_changed', calculateDistance);

        var startAddress = $('#origin-input').val();
        var endAddress = $('#destination-input').val();

        // Hàm tính toán khoảng cách giữa hai điểm
        // function calculateDistance() {
        //     var origin = originAutocomplete.getPlace();
        //     var destination = destinationAutocomplete.getPlace();

        //     if (!origin || !destination) {
        //         return;
        //     }



        //     directionsService.route({
        //         origin: origin.geometry.location,
        //         destination: destination.geometry.location,
        //         travelMode: 'DRIVING'
        //     }, function(response, status) {
        //         if (status === 'OK') {
        //             var distance = response.routes[0].legs[0].distance.text;

        //             var tmp = distance.replace(" km", "");
        //             tmp = tmp.replace(" m", "");
        //             tmp = tmp.replace(" mi", "");
        //             tmp = tmp.replace(",", "");
        //             tmp = parseInt(tmp);
        //             console.log('tmp: ' + tmp);
        //             var price = 14000;
        //             var type = $('#type').val();

        //             if(tmp > 30){
        //                 price = 12000;
        //             }

        //             if(type == "4 chỗ"){
        //                 price = 14000;
        //             }
        //             if(type == "7 chỗ"){
        //                 price = 19000;
        //             }
        //             if(type == "16 chỗ"){
        //                 price = 22000;
        //             }

        //             let data = {
        //                 total_km: tmp,
        //                 price: price,
        //                 type: type,
        //             };

        //             $.ajax({
        //                 url: '/total.php',
        //                 type: "POST",
        //                 data: data,
        //                 dataType: "json",
        //                 success: function (response) {
                            
        //                     $('#input_total').val( response.total );
        //                     $('#total').html(response.total );


        //                 },
        //                 error: function(XMLHttpRequest, textStatus, errorThrown) { 
                            
        //                 }   
        //             });

                    
        //             var total = tmp * price;
        //             console.log('total: ' + total);
        //             total = total.toLocaleString('it-IT', {style : 'currency', currency : 'VND'});

                    
        //             console.log('Distance: ' + distance);
        //         } else {
        //             window.alert('Directions request failed due to ' + status);
        //         }
        //     });
        // }

        function register(){
			
       
            let error = false;
            $('.error-mess').addClass('hidden');

            var origin_input = $('#origin-input').val();
            if(origin_input == ''){
                $('#origin-input-mess').html('Vui lòng nhập điểm đi');
                $('#origin-input-mess').removeClass('hidden');
                error = true;
            }

            var destination_input = $('#destination-input').val();
            if(destination_input == ''){
                 $('#destination-input-mess').html('Vui lòng nhập điểm đến');
                 $('#destination-input-mess').removeClass('hidden');
                error = true;
            }

            var phone = $('#phone').val();
            if(phone == ''){
                $('#phone-mess').html('Vui lòng nhập số điện thoại');
                $('#phone-mess').removeClass('hidden');
                error = true;
            }else{
                if(phone.toString().length != 10){
                    $('#phone-mess').html('Số điện thoại phải 10 ký tự');
                    $('#phone-mess').removeClass('hidden');
                    error = true;
                }
             
            }

            var date = $('#date').val();
            if(date == ''){
                $('#date-mess').html('Vui lòng nhập ngày giờ');
                $('#date-mess').removeClass('hidden');
            
                error = true;
            }
            var input_total = $('#input_total').val();
            var type = $('#type').val();
            if (error == false) {

                let dataInput = {
                    origin_input: origin_input,
                    destination_input: destination_input,
                    phone: phone,
                    date: date,
                    total: input_total,
                    type: type,
                };

                $.ajax({
                    url: '/iframe/sendmail.php',
                    type: "POST",
                    data: dataInput,
                    dataType: "json",
                    success: function (response) {
						
                        if(response.status == 1){
                            alert('Đặt xe thành công');
                        }else{
                             alert('Đặt xe không thành công');
                        } 
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) { 
                        alert('Đặt xe thành công'); 
                    }   
                });
            }else{
				console.log('Lỗi');
            }
        }
        
        

    </script>

<script>
        function calculateDistance() {

            if(document.getElementById('origin-input').value != "" && document.getElementById('destination-input').value != ""){

                var startAddress = document.getElementById('origin-input').value + ' Việt Nam';
                var endAddress = document.getElementById('destination-input').value + ' Việt Nam';

                // Chuyển đổi địa chỉ thành tọa độ sử dụng Nominatim API
                axios.all([
                    axios.get(`https://nominatim.openstreetmap.org/search?q=${startAddress}&format=json&limit=1`),
                    axios.get(`https://nominatim.openstreetmap.org/search?q=${endAddress}&format=json&limit=1`)
                ])
                .then(axios.spread((startResponse, endResponse) => {
                    var startCoords = startResponse.data[0];
                    var endCoords = endResponse.data[0];

                    // Tính khoảng cách giữa hai điểm sử dụng Haversine Formula
                    var distance = calculateHaversineDistance(startCoords.lat, startCoords.lon, endCoords.lat, endCoords.lon);
                    var totalKm = distance.toFixed(2);

                        var price = 14000;
                        var type = $('#type').val();

                        if(totalKm > 30){
                            price = 12000;
                        }

                        if(type == "Xe máy"){
                            price = 7500;

                            if(totalKm > 2){
                                price = 6000;
                            }
                        }

                        if(type == "4 chỗ"){
                            price = 14000;
                        }
                        if(type == "7 chỗ"){
                            price = 19000;
                        }
                        if(type == "16 chỗ"){
                            price = 22000;
                        }

                        let data = {
                            total_km: totalKm,
                            price: price,
                            type: type,
                        };

                        $.ajax({
                            url: '/iframe/total.php',
                            type: "POST",
                            data: data,
                            dataType: "json",
                            success: function (response) {
                                
                                $('#input_total').val( response.total );
                                $('#total').html(response.total);


                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) { 
                                
                            }   
                        });

                    
                    // Hiển thị kết quả
                    // document.getElementById('result').innerText = `Khoảng cách giữa điểm đi: ${startAddress} và điểm đến ${endAddress}: ${distance.toFixed(2)} km`;
                }))
                .catch(error => {
                    console.error('Error:', error);
                });
            }

        }

        function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
            var R = 6371; // Đường kính trái đất trong km
            var dLat = deg2rad(lat2 - lat1);
            var dLon = deg2rad(lon2 - lon1);
            var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
                    Math.sin(dLon/2) * Math.sin(dLon/2);
            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            var d = R * c;
            return d;
        }

        function deg2rad(deg) {
            return deg * (Math.PI/180);
        }
    </script>
</body>

</html>
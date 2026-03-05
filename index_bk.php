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
    <link href="assets/css/style.css?03" rel="stylesheet">
    <link href="assets/css/button.css?03" rel="stylesheet">
    <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">

    <link href="https://fonts.googleapis.com/css?family=Fira+Sans+Condensed:700,800%7COpen+Sans:400,600,700"
        rel="stylesheet">

    <script type="text/javascript" src="assets/js/modernizr-2.6.2.min.js"></script>

    <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC80cWzNTQRdsZ07LMCISR3YMbMMLDqFoE&libraries=places,directions&region=VN"></script> -->

</head>

<body>

    <div id="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-9">
                    <div class="contacts">
                        <div><span class="fa fa-phone"></span> 02372878787</div>
                        <div class="hidden-xs hidden-ms"><span class="fa fa-skype"></span> Xanhsmtaxi.net</div>
                        <div class="hidden-xs hidden-ms"><span class="fa fa-phone"></span> Mỹ Tho, Tiền Giang</div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-3">
                    <div class="social social-small visible-lg">
                        <a href="#" class="fa fa-twitter"></a>
                        <a href="#" class="fa fa-facebook"></a>
                        <a href="#" class="fa fa-instagram"></a>
                        <a href="#" class="fa fa-google-plus"></a>
                        <a href="#" class="fa fa-pinterest"></a>
                    </div>
                    <a href="tel:02372878787" class="btn btn-xs btn-black-bordered pull-right">Đặt xe ngay</a>
                </div>
            </div>
        </div>
    </div>
    <div class="nav-wrapper" id="nav-wrapper">
        <nav class="navbar navbar-static navbar-affix" data-spy="affix">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar top-bar"></span>
                        <span class="icon-bar middle-bar"></span>
                        <span class="icon-bar bottom-bar"></span>
                    </button>
                    <a class="logo" href="index.html"><img style="width: 200px;" src="assets/images/logo-inner.png" alt="TaxiPark"></a>
                </div>
                <div id="navbar" class="navbar-collapse collapse">
                    <button type="button" class="navbar-toggle collapsed">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar top-bar"></span>
                        <span class="icon-bar middle-bar"></span>
                        <span class="icon-bar bottom-bar"></span>
                    </button>
                    <ul class="nav navbar-nav">
                        <li class="">
                            <a href="#">Trang chủ</a>
                            
                        </li>
                        <li class="current_page_item"><a href="#">Đặt xe</a></li>
                        <li><a href="#">Dịch vụ taxi</a></li>
                        
                        <li><a href="#">Tin tức</a></li>
                        <li><a href="#">Liên hệ</a></li>
                   
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <header class="page-header" style="background-image: url(assets/images/_inner-bg.jpg);">
        <div class="container">
            <ol class="bread">
                <li>
                    <a href="/"><span>Trang chủ</span></a>
                </li>
                <li class="divider"><span>//</span></li>
                <li>
                    <span>Đặt Taxi Tiền Giang Mỹ Tho</span>
                </li>
            </ol>
            <h1>App đặt xe trên điện thoại thông minh</h1>
        </div>
    </header>

    
    <div id="homepage-block-3" data-zs-speed="12000" data-zs-interval="7000" data-zs-bullets="false"
        data-zs-switchSpeed="4000" data-zs-src='["assets/images/_homepage-3-2-bg.webp", "assets/images/_homepage-3-bg0.jpg"]'>
        <div class="container">
    
            <section class="form-taxi-short">
                <div class="container">
                    <form id="form-register" class="form-validate">
                        <h3 class="aligncenter">App đặt <span class="yellow">xe Taxi trên điện thoại thông minh</span></h3>
                        <div class="menu-types">
                            <a href="#" data-value="4 chỗ"  onclick="calculateDistance()" class="car-select-0 type-1  active">4 chỗ</a>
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


    <section id="tariffs">
        <div class="container">
            <h4 class="yellow">Bảng giá taxi Tiền Giang Mỹ Tho</h4>
            <h2 class="h1">Giá rẻ</h2>
            <div class="row">
                <div class="col-md-4 col-sm-6">
                    <div class="item matchHeight">
                        <div class="image"><img src="assets/images/_tariff-1.png" class="full-width" alt="Tariff"></div>
                        <h4>4 chỗ</h4>
                        
                        <div class="price">16k<span>/km</span></div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="item matchHeight">
                        <div class="image"><img src="assets/images/_tariff-2.png" class="full-width" alt="Tariff"></div>
                        <h4>7 chỗ</h4>
                        
                        <div class="price">19k<span>/km</span></div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="item matchHeight">
                        <div class="image"><img src="assets/images/_tariff-4.png" class="full-width" alt="Tariff"></div>
                        <h4>16 chỗ</h4>
                        
                        <div class="price">22k<span>/km</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <section id="download" class="parallax" style="background-image: url(assets/images/_download-bg.jpg);">
        <div class="container">
            <h4 class="yellow">Liên hệ chúng tôi qua app</h4>
            <h2 class="h1">Download The App</h2>
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <div class="items row">
                        <div class="col-md-2 visible-md visible-lg"><span class="num">01.</span></div>
                        <div class="col-md-10">
                            <h5 class="yellow">Fast booking</h5>
                            <p>Nam ac ligula congue, interdum enim sit amet, fermentum nisi.</p>
                        </div>
                        <div class="col-md-2 visible-md visible-lg"><span class="num">02.</span></div>
                        <div class="col-md-10">
                            <h5 class="yellow">Easy to use</h5>
                            <p>Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-md-push-4 col-sm-12">
                    <div class="items items-right row">
                        <div class="col-md-10">
                            <h5 class="yellow">GPS searching</h5>
                            <p>Ut elementum tincidunt erat vel ornare. Suspendisse ac felis non diam pretium.</p>
                        </div>
                        <div class="col-md-2 visible-md visible-lg"><span class="num">03.</span></div>
                        <div class="col-md-10">
                            <h5 class="yellow">Bonuses for ride</h5>
                            <p>Phasellus l et porta tortor dignissim at. Pellentesque gravida tortor at euismod mollis.
                            </p>
                        </div>
                        <div class="col-md-2 visible-md visible-lg"><span class="num">04.</span></div>
                    </div>
                </div>
                <div class="col-md-4 col-md-pull-4 col-sm-12">
                    <div class="mob">
                        <a href="#"><img src="assets/images/_app-google.png" alt="App"></a>
                        <a href="#"><img src="assets/images/_app-apple.png" alt="App"></a>
                    </div>
                </div>

            </div>
        </div>
    </section> -->


    <section id="partners">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-12">
                    <h4 class="black margin-0">Đối tác</h4>
                    <h2 class="white margin-0">của chúng tôi</h2>
                </div>
                <div class="col-md-9 col-sm-12">
                    <div class="row items">
                        <div class="col-md-5ths col-sm-3 col-ms-4 col-xs-6"><a href="#"><img
                                    src="assets/images/_partner-1.png" alt="Partner"></a></div>
                        <div class="col-md-5ths col-sm-3 col-ms-4 col-xs-6"><a href="#"><img
                                    src="assets/images/_partner-2.png" alt="Partner"></a></div>
                        <div class="col-md-5ths col-sm-3 col-ms-4 col-xs-6"><a href="#"><img
                                    src="assets/images/_partner-3.png" alt="Partner"></a></div>
                        <div class="col-md-5ths col-sm-3 col-ms-4 col-xs-6"><a href="#"><img
                                    src="assets/images/_partner-4.png" alt="Partner"></a></div>
                        <div class="col-md-5ths col-sm-3 col-ms-4 col-xs-6"><a href="#"><img
                                    src="assets/images/_partner-5.png" alt="Partner"></a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="block-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 col-ms-6">
                    <h4>Giới thiệu</h4>
                    <p>CÔNG TY TNHH DỊCH VỤ XE NGỌC THƯ</p>
                    <p></p>
                    <div class="social-small social-yellow">
                        <a href="#" class="fa fa-twitter"></a>
                        <a href="#" class="fa fa-facebook"></a>
                        <a href="#" class="fa fa-instagram"></a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-5 hidden-md hidden-sm hidden-xs hidden-ms">
                    <h4>Dịch vụ</h4>
                    <div class="row">
                        <div class="col-md-5">
                            <ul class="nav navbar-nav">
                                <li class="active"><a href="#">Taxi Tiền Giang Mỹ Tho</a></li>
                                <li><a href="#">Taxi Mỹ Tho</a></li>
                                <li><a href="#">Taxi Tiền Giang</a></li>
                                <li><a href="#">Taxi Gò Công</a></li>

                            </ul>
                        </div>
                        <div class="col-md-5">
                            <ul class="nav navbar-nav">
                                <li><a href="#">Taxi giá rẻ</a></li>
                                <li><a href="#">Taxi liên tỉnh</a></li>
                                <li><a href="#">Taxi miền tây</a></li>
                                <li><a href="#">Taxi giá tốt</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-ms-6">
                    <h4>Liên hệ</h4>
                    <p><span class="yellow">Địa chỉ:</span> Số 153 Đường Nguyễn Thị Thập, Phường 5, Tp. Mỹ Tho, Tỉnh Tiền Giang</p>
                    
                    <ul class="address">
                        <li><span class="fa fa-phone"></span>02372878787</li>
                        <li><span class="fa fa-envelope"></span><a href="#">datxe@xanhsmtaxi.net</a></li>
                        <li><span class="fa fa-skype"></span>xanhsmtaxi.net</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <a href="http://like-themes.com">Like-themes</a> 2017 © All Rights Reserved <a href="#">Terms of use</a>
            <a href="#" class="go-top hidden-xs hidden-ms"></a>
        </div>
    </footer>

    <div id="button-contact-vr" class="">
			<div id="gom-all-in-one"><!-- v3 -->
                <!-- zalo -->
				<div id="zalo-vr" class="button-contact">
					<div class="phone-vr">
						<div class="phone-vr-circle-fill"></div>
						<div class="phone-vr-img-circle">
							<a target="_blank" href="https://zalo.me/02372878787">				
								<img src="https://taximytho.com/wp-content/plugins/button-contact-vr/img/zalo.png">
							</a>
						</div>
					</div>
				</div>
				<!-- end zalo -->
    
				
				<!-- Phone -->
				<div id="phone-vr" class="button-contact">
					<div class="phone-vr">
						<div class="phone-vr-circle-fill"></div>
						<div class="phone-vr-img-circle">
							<a href="tel:02372878787">				
								<img src="https://taximytho.com/wp-content/plugins/button-contact-vr/img/phone.png">
							</a>
						</div>
					</div>
				</div>
				<!-- end phone -->

			    </div><!-- end v3 class gom-all-in-one -->

			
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
        // var originInput = document.getElementById('origin-input');
        // var destinationInput = document.getElementById('destination-input');
        // var originAutocomplete = new google.maps.places.Autocomplete(originInput);
        // var destinationAutocomplete = new google.maps.places.Autocomplete(destinationInput);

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
                    url: '/sendmail.php',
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
                            url: '/total.php',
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
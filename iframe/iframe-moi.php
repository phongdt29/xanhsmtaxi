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

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD4yvVMFAVKlzfWceJ3fLUmUGOPjGbVwLU&libraries=places,directions&region=VN"></script>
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
                            <a href="#" data-value="4 chỗ"  onclick="calculateDistance()" class="car-select-0 type-1  active">4 chỗ</a>
                            <a href="#" data-value="7 chỗ" onclick="calculateDistance()"  class="car-select-2 type-2">7 chỗ</a>
                            <a href="#" data-value="16 chỗ" onclick="calculateDistance()"  class="car-select-4 type-4">16 chỗ</a>

                            <input type="hidden" id="type"  name="type-value" class="type-value ajaxField" value="4 chỗ">
                        </div>
                        <div class="row form-with-labels">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" id="origin-input" onchange="calculateDistance()" name="from" value="" placeholder="Điểm đi..."
                                        class="ajaxField input-click required"><span class="fa fa-map-marker"></span>
                                    
                                </div>
                                <p class="error-mess" id="origin-input-mess"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" id="destination-input" onchange="calculateDistance()" name="to" value="" placeholder="Điểm đến..." class="input-click ajaxField"><span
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
                            <div class="yellow" style="font-weight: bold" id="result"></div>
                        </div>

                        
                        <input type="hidden" id="input_total" name="type" value="" class="ajaxField">
						<input type="hidden" id="total_km" name="total_km" value="" class="ajaxField">
                        <input type="button" onclick="register()" value="Đặt xe" class="btn btn-lg btn-yellow aligncenter">
                        <input type="hidden" id="type" name="type" value="2" class="ajaxField">
                        <div id="result"></div>
                        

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
        var originAutocomplete, destinationAutocomplete;
		
		let formatter = new Intl.NumberFormat('vi-VN', {
			style: 'currency',
			currency: 'VND'
		});
		
		

        function initAutocomplete() {
            originAutocomplete = new google.maps.places.Autocomplete(
                document.getElementById('origin-input'), { types: ['geocode'] });
            destinationAutocomplete = new google.maps.places.Autocomplete(
                document.getElementById('destination-input'), { types: ['geocode'] });
			
			originAutocomplete.addListener('place_changed', () => {
				const place = originAutocomplete.getPlace();
				console.log('Origin place changed:', place);
				calculateDistance();
			});

			
			destinationAutocomplete.addListener("place_changed", () => {
				const place = destinationAutocomplete.getPlace();
				console.log('Origin place changed:', place);
				console.log('calculateDistance destinationAutocomplete');
				calculateDistance();
			  // tính khoảng cách
			});
        }
		
		

        function calculateDistance() {
            var origin = document.getElementById('origin-input').value;
            var destination = document.getElementById('destination-input').value;
			console.log(origin);
			console.log(destination);
			if(origin != "" && destination != ""){
				var service = new google.maps.DistanceMatrixService();
				service.getDistanceMatrix({
					origins: [origin],
					destinations: [destination],
					travelMode: 'DRIVING',
				}, function(response, status) {
					if (status !== 'OK') {
						document.getElementById('result').innerText = 'Error: ' + status;
					} else {
						var result = response.rows[0].elements[0];
						if (result.status === 'OK') {
							document.getElementById('input_total').value = result.distance.text;
							document.getElementById('result').innerText = 'Khoảng cách: ' + result.distance.text + '\nThời gian dự kiến di chuyển: ' + result.duration.text;
								
							var distance = result.distance.text; 
							var totalKm = distance.replace(" km", "");

							totalKm = parseInt(totalKm);
							console.log('tmp: ' + totalKm);
							var price = 14000;
							var type = $('#type').val();
							var totalKmLimit  = 30;
							var priceNext = 12000;
							
							if(type == '4 chỗ'){
								priceStart = 12000;
								price = 15000;
								priceNext = 12000;
							}else if(type == '7 chỗ'){
								priceStart = 15000;
								price = 19000;
								priceNext = 15000;
							}else if(type == '16 chỗ'){
								priceStart = 20000;
								price = 25000;
								priceNext = 20000;
							}

							if(totalKm <= totalKmLimit){
								total = totalKm * price;
							}else{
								total = (totalKmLimit * price)+ (totalKm - totalKmLimit) * priceNext;

							}

							total = priceStart + total;
							
							document.getElementById('total_km').value = totalKm;

							var totalText = 'Giá tiền mở cửa : '+ formatter.format(priceStart) +' <br/> Đơn giá : '+ formatter.format(price) +' / km <br/> Quảng đường : '+totalKm+' km<br/> Tổng số tiền đặt xe tạm tính là: ' + formatter.format(total) + ' ';
							// document.getElementById('total').innerText = totalText;
							// document.getElementById('result').innerText = 'Khoảng cách: ' + result.distance.text + '\nThời gian dự kiến di chuyển: ' + result.duration.text;
							document.getElementById('result').innerHTML  = totalText;

						} else {
							document.getElementById('result').innerText = 'Không thể tính toán khoảng cách';
						}
					}
				});
			}
        }

        document.getElementById('form-register').onsubmit = function(event) {
            event.preventDefault();
            calculateDistance();
        };

        google.maps.event.addDomListener(window, 'load', initAutocomplete);
		
		function trackPageView(page_path) {
			gtag('event', 'page_view', {
				page_path: page_path
			});
		}

		// Example usage
		trackPageView('/iframe');
  

		document.addEventListener('DOMContentLoaded', function() {
			document.querySelectorAll('input.input-click').forEach(function(element) {
				element.addEventListener('click', function() {
					gtag('event', 'click', {
					'event_category': 'Input Search Address',
					'event_label': element.id || element.textContent
					});
				});
			});
		});

    </script>
    
</body>

</html>
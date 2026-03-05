<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->SMTPDebug = 0;
        $mail->isSMTP(); // Sử dụng SMTP để gửi mail
        
        $mail->Host = 'smtp.gmail.com'; // Server SMTP của gmail
        $mail->SMTPAuth = true; // Bật xác thực SMTP
        $mail->Username = 'dangphong.it@gmail.com'; // Tài khoản email
        $mail->Password = 'vbuh hnwm vyec yyme'; // Mật khẩu ứng dụng ở bước 1 hoặc mật khẩu email
        $mail->SMTPSecure = 'ssl'; // Mã hóa SSL
        $mail->Port = 465; // Cổng kết nối SMTP là 465

        //Recipients
        $mail->setFrom('dangphong.it@gmail.com', 'xanhsmtaxi.net'); // Địa chỉ email và tên người gửi
        $mail->addAddress('thu446163@gmail.com', 'Mr Thu'); // Địa chỉ mail và tên người nhận

        //Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Dat xe xanhsmtaxi.net'; // Tiêu đề

        $origin_input = 'Điểm đi: '. $_POST['origin_input'] ?? '';
        $destination_input = 'Điểm đến: '. $_POST['destination_input'] ?? '';
        $phone = 'Số điện thoại: '. $_POST['phone'] ?? '';
        $date = 'Ngày và giờ: '. $_POST['date'] ?? '';
        $total = 'Tạm tính: '. $_POST['total'] ?? '';
        $type = 'Loại xe: '. $_POST['type'] ?? '';
		$totalPrice = 'Số tiền tạm tính : '. $_POST['total_price'] ?? '';

        
        $html = $origin_input . '<br/>';
        $html .= $destination_input . '<br/>';
        $html .= $phone . '<br/>';
        $html .= $date . '<br/>';
        $html .= $total . '<br/>';
        $html .= $type . '<br/>';
		$html .= $totalPrice . '<br/>';
		
		
		
		$template = '<!DOCTYPE html>
					<html lang="en">
					<head>
						<meta charset="UTF-8">
						<meta name="viewport" content="width=device-width, initial-scale=1.0">
						<title>Email Template</title>
						<style>
							body {
								font-family: Arial, sans-serif;
								margin: 0;
								padding: 0;
								background-color: #f4f4f4;
							}
							.container {
								width: 100%;
								max-width: 600px;
								margin: 0 auto;
								background-color: #ffffff;
								box-shadow: 0 0 10px rgba(0,0,0,0.1);
							}
							.header {
								background-color: #007BFF;
								color: #ffffff;
								padding: 20px;
								text-align: center;
							}
							.header h1 {
								margin: 0;
							}
							.content {
								padding: 20px;
							}
							.content h2 {
								color: #333333;
							}
							.content p {
								color: #666666;
							}
							.cta-button {
								display: inline-block;
								padding: 10px 20px;
								margin: 20px 0;
								background-color: #28a745;
								color: #ffffff;
								text-align: center;
								text-decoration: none;
								border-radius: 5px;
							}
							.footer {
								background-color: #f4f4f4;
								color: #666666;
								text-align: center;
								padding: 10px;
								font-size: 12px;
							}
							.footer a {
								color: #007BFF;
								text-decoration: none;
							}
							.footer a:hover {
								text-decoration: underline;
							}
						</style>
					</head>
					<body>
						<div class="container">
							<div class="header">
								<h1 style="color: #fff">Đặt xe xanhsmtaxi</h1>
							</div>
							<div class="content">
								<h2>Thông tin đặt xe!</h2>
								'.$html.'
								<a href="#" style="color: #fff" class="cta-button">Hoàn tất</a>
							</div>
							<div class="footer">
								<p>Email tự động đặt xe từ xanhsmtaxi</p>
								<p>Vui lòng không reply email này </p>
							</div>
						</div>
					</body>
					</html>';
		

        $mail->Body = $template; // Nội dung

        $mail->send();

        header('Content-type: application/json');
        $data = array('status' => 1);
        echo json_encode($data); die;
        echo 'Gửi mail thành công';
    } catch (Exception $e) {
        header('Content-type: application/json');
        $data = array('status' => 0);
        echo json_encode($data); die;
        echo 'Gửi mail không thành công. Mailer Error: ', $mail->ErrorInfo;
    }
?>
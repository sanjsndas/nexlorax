<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
   
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nexlorax - Request accepted!</title>
        <meta property="og:title" content="Nexlorax - Request accepted!" />
        <meta property="og:image" content="logo-white.png"/>
        
        <meta property="og:description" content="Nexlorax - Request accepted!">
        <meta name="description" content="Nexlorax - Request accepted!">

        <link rel="stylesheet" href="vendor/css/bootstrap.css">
        <link rel="stylesheet" href="vendor/css/bootstrap-icons.css">

        

        <link rel="shortcut icon" href="logo-white.png" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Bakbak+One&display=swap" rel="stylesheet">
        
        
        
        </head>

        <body>

            

            <section>
                <div class="container head">
                    <div class="logo">
                        <img class="log_img" src="logo-white.png" alt="">
                        <h2 class="s_name"> Nexlorax </h2>
                    </div>
                    <div class="nav-wrap">
                        <nav>
                            <ul class="head-nav promo--elementmn ">
                                <li>
                                    <a class="nav-link" href="./">  Home </a>
                                </li>
                                <li>
                                    <a class="nav-link" href="./#stats"> These numbers will help you learn more about us </a>
                                </li>
                                
                            </ul>
                        </nav>
                        <div class="search-form">
                            <input type="text" class="search form-control" placeholder="Search">
                            <a href="#" class="search-link"><i class="bi bi-search"></i></a>
                        </div>
                    </div>
                </div>
                <div class="main-view">
                    <div class="container main-block">
                        <h1 class="main-title"> Welcome to Nexlorax, your premier subscription service delivering stylish clothing and accessories right to your doorstep. Experience the convenience of a personalized wardrobe refresh every month, tailored to your taste and lifestyle. Join Nexlorax today and step up your fashion game effortlessly with curated selections designed just for you. </h1>
                        
                    </div>
                    <div class="back-video">
                    <div class="color-overlay"></div>
                    <video src="album/pictures_video_6a62e014978e62.88035555.mp4" autoplay muted loop></video>
                    </div>
                </div>
            </section>
            


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-catalog-fieldby{
		margin: 0px;
		padding: 0px;
		font-family: 'Inter', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 310px 0px;
	}
	.bodyClass1-catalog-fieldby{
		background: #fffef8;
		color: #ffffff;
	}
	.bodyClass2-catalog-fieldby{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-catalog-fieldby{
		background: #fff;
		color: #111;
	}
	.wrapage-block-catalog-fieldby{
		background-size: 100%;
		width: 100%;
	}
	.box_main-catalog-fieldby{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-catalog-fieldby h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-catalog-fieldby p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-catalog-fieldby{
		text-align: start;
	}
	.mainBlock-catalog-fieldby ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-catalog-fieldby ul>li span{
		font-weight: bold;
	}
	.mainBlock-catalog-fieldby{
		max-width: 924px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-catalog-fieldby .cBlock-catalog-fieldby{
		text-align: start;
	}

	.bodyClass3-catalog-fieldby .mainBlock-catalog-fieldby{
		background: none;
		border-top: 2px dashed #f0e4d7;
		border-bottom: 2px dashed #f0e4d7;
	}
	.bodyClass2-catalog-fieldby .mainBlock-catalog-fieldby{
		background: #2C061F;
		color: #fff !important;
		box-shadow: 0px 0px 20px #2C061F;
	}
	.bodyClass2-catalog-fieldby .mainBlock-catalog-fieldby p{
		color: #fff !important;
	}
	.bodyClass1-catalog-fieldby .mainBlock-catalog-fieldby{
		background: #009D77;
		color: #ffffff;
		border-left: 3px solid #045757;
	}
	.bodyClass1-catalog-fieldby .mainBlock-catalog-fieldby p{
		color: #ffffff !important;
	}
	.order-catalog-fieldby{
		font-size: 22px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-catalog-fieldby p{
			padding: 0px 15px;
		  }
		  .box_main-catalog-fieldby h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-catalog-fieldby{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-catalog-fieldby{
			height: 100%;
		}
	}
</style>
<div class="bodyClass1-catalog-fieldby" id="mainWrapp-catalog-fieldby">


	<div class="wrapage-block-catalog-fieldby">
		<div class="box_main-catalog-fieldby">
			<div class="mainBlock-catalog-fieldby">
				<p>We're truly grateful for your outreach and the confidence you've placed in us. Your support empowers our dedicated team to enhance the caliber of our offerings continually.</p>
<p>Remember, your insights, feedback, and suggestions are invaluable to our growth and evolution. If there's anything on your mind or if you require assistance, please feel free to reach out. Our commitment is to be readily available to assist you.</p>
<p class="cBlock-catalog-fieldby">With heartfelt thanks and warm wishes!</p>
			</div>
		</div>
	</div>


</div>





            <style>
                body{
                    direction: ltr;
                    font-family: 'Catamaran', sans-serif !important;
                    font-size: 15px;
                    margin: 0;
                    padding: 0;
                    line-height: 1.5;
                }
    
                h1,
                h2,
                h3,
                h4,
                h5,
                h6 {
                    margin: 0;
                }
    
                ul {
                    margin: 0;
                    padding: 0;
                }
    
                button {
                    cursor: pointer;
                }
    
                img {
                    display: block;
                }
    
                a {
                    text-decoration: none;
                }
    
                li {
                    list-style: none;
                }
    
                video, img {
                    max-width: 100%;
                }
    
                .head {
                    padding: 40px 0;
                    display: flex;
                    gap: 10px;
                    align-items: center;
                    justify-content: space-between;
                    flex-direction: row;
                }
    
                .logo {
                    display: flex;
                    align-items: center;
                }
    
                .log_img {
                    width:55px;
                    padding: 0;
                    margin: 0 14px;
                }
    
                .s_name {
                    color: inherit;
                    font-weight: 600;
                    font-size: 23px;
                }
                .pad-wrad {
                    padding: 83px 0px;
                }
                .nav-wrap {
                    display: flex;
                    align-items: center;
                    gap: 14px;
                    flex-direction: row;
                }
    
                .head-nav {
                    display: flex;
                    gap: 20px;
                    box-shadow: inset -1px 0 0 rgb(71, 71, 71);
                    padding: 0 11px;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: center;
                }
    
                .nav-link {
                    color: inherit;
                    font-size: 16px;
                    font-weight: 600;
                    text-transform: inherit
                }
    
                .search-form {
                    display: flex;
    
                }
    
                .search-link {
                    padding: 11px;
                }
    
                .bi-search {
                    color: black;
                    font-size: 16px;
                }
    
                .main-view {
                    position: relative;
                    width: 100%;
                    height: auto;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    overflow: hidden;
                    padding:  394px 0;
                }
    
                .back-video {
                    position: absolute;
                    width: 100%;
                    height: 100%;
    
                }
    
                .color-overlay {
                    position: absolute;
                    width: 100%;
                    height: 100%;
                    background-color: rgba(54, 51, 83, 0.6);
                    opacity: 0.5;
                }
    
                .back-video > video {
                    display: block;
                    height: 100%;
                    width: 100%;
                    object-fit: cover;
                }
    
                .main-block {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    z-index: 1;
                }
    
                .main-title {
                    color: #ffffff;
                    font-size:  44px;
                    font-weight: 600;
                    text-transform: inherit;
                    line-height: 1.1;
                    margin-bottom: 59px;
                    text-align: center;
                }
    
                .statistics {
                    position: relative;
                    padding-top: 162px;
                    padding-bottom:  162px;
                    display: flex;
                    justify-content: center;
                    gap: 30px;
                    flex-direction: row-reverse;
                }
    
                .left, .right {
                    width: calc(100% / 2 - 15px);
                }
    
                .left {
                    position: relative;
                    display: flex;
                    justify-content: center;
                    flex-direction: row-reverse;
                }
    
                .up-block {
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                }
    
                .down-block {
                    display: flex;
                    flex-direction: column;
    
                }
    
                .stats-box {
                    padding: 24px 24px;
                    margin: 23px;
                    width: 174px;
                    border-radius: 30px;
                    background: #ffffff;
                    box-shadow: 0 1.5px 12px 2px rgb(0 0 0 / 6%);
                }
    
                .stats-img {
                    font-size: 76px;
    
                }
    
                .stats-value {
                    font-size: 23px;
                    font-weight: 600;
                    margin: 8px 0px;
                }
    
                .stats-text {
                    font-size: 16px;
                    font-weight: bold;
                    word-break: break-word;
                }
    
                .back-hexa-opacity {
                    position: absolute;
                    z-index: -2;
                    left: 0;
                    top: 162px;
                }
    
                .back-hexa {
                    position: absolute;
                    z-index: -1;
                    bottom: 0;
                }
    
                .right {
                    display: flex;
                    flex-direction:  column;
                }
    
                .stats-title {
                    margin-top: 40px;
                    font-size: 39px;
                    font-weight: 600;
                    text-transform: inherit;
                    margin-bottom: 40px;
                }
    
                .stats-text-second-title {
                    font-size: 23px;
                    margin-bottom: 20px;
                }
    
                .video-box {
                    margin-bottom: 20px;
                    border-radius: 10px;
                    overflow: hidden;
                }
    
    
                .primary-content-box {
                    display: flex;
                    flex-direction: column-reverse;
                    gap: 20px;
                    align-items: center;
                }
    
    
                .content-wrap-img {
                    width: 50%;
                    display: flex;
                    justify-content: center;
                    overflow: hidden;
                }
    
                .content-img  {
                    object-fit: cover;
                }
    
                .content-wrap-text {
                    padding-left: 37px;
                    padding-right: 37px;
                    width: 100%;
                }
    
    
                .content-text {
                    font-family: 600;
                    font-style: fw-normal;
                    font-size: 15px;
                    color: inherit;
                }
    
                .content-title {
                    font-weight: 600;
                    text-transform: inherit;
                    font-size: 39px;
                    text-align: center;
                    color: inherit;
                    margin-bottom:  37px;
                }
    
                .price {
                    margin-top: 24px;
                    font-family: 600;
                    font-style: fw-normal;
                    font-size: 23px;
                    color: inherit;
                }
    
    
                .work-stages {
                    padding-top: 162px;
                    padding-bottom: 162px;
                }
    
                .work-stages-title {
                    font-weight: 600;
                    text-transform: inherit;
                    font-size: 39px;
                    text-align: center;
                    color: inherit;
                    margin-bottom:  37px;
                }
    
    
                .work-stages-wrap-row {
                    display: flex;
                    justify-content: center;
                    gap: 30px;
                    flex-direction:row-reverse;
                    align-items: center;
                }
    
                .work-stages-item, .work-stages-img {
                    width: calc(100% / 2 - 15px);
                }
    
                .work-stages-item {
                    display: flex;
                    flex-direction: column;
                }
    
                .work-stages-img img {
                    max-width: 477px;
                    max-height:  394px;
                    display: block;
                    margin: 0 auto;
                }
    
                .work-stages-text {
                    margin-top: 37px;
                    font-size: 21px;
                    text-transform: uppercase;
                    font-weight: 600;
                }
    
                .customer-review-title {
                    font-weight: 600;
                    text-transform: inherit;
                    font-size: 39px;
                    text-align: center;
                    color: inherit;
                    margin-bottom:122px;
                }
    
                .comment-box {
                    margin: 65px 0 24px 0;
                    padding: 40px 120px 40px 120px;
                    box-shadow: 0 0 15px rgb(0 0 0 / 10%);
                    border: 2px solid #F94A29;
                    border-radius: 20px;
                    direction: ltr;
                }
                .map iframe {
                    height: 435;
                }
                .slider__item {
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    position: relative;
                }
    
                .pic img {
                    margin: 0 auto;
                    border-radius: 50%;
                    position: absolute;
                    top: -50px;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    border: 5px solid #F94A29;
                    box-shadow: 0px 0px 0px #F94A29;
    
                }
    
                .slick-slide{
                    height: auto;
                }
    
                .slick-prev {
                    left: -80px;
                }
    
                .slick-next {
                    right: -80px;
                }
    
                .slick-prev:before, .slick-next:before{
                    color: #F94A29;
                    font-size: 39px;
                }
    
                .slick-prev {
                    left: -59px;
                }
    
                .slick-next {
                    right: -59px;
                }
    
                .slick-list {
                    overflow-x: clip;
                    overflow-y: inherit;
                }
    
                .comment-person {
                    text-align: center;
                    margin-top: 24px;
                    margin-bottom: 20px;
                    font-weight: 600;
                    font-size:   23px;
                    color: inherit;
                }
    
                .comment-text {
                    text-align: center;
                    margin-bottom: 20px;
                    font-size:   16px;
                    color: inherit;
                }
    
                .contact-us {
                    display: flex;
                    gap: 30px;
                    padding-top: 162px;
                    padding-bottom: 162px;
                    flex-direction: column;
                }
    
                .contact-us-img {
                    background: url(album/illustrations_header_6a62e012c61d32.80889952.jpg);
                    background-position: center;
                    background-size: cover;
                    width: 100%;
                }
    
                .contact-us-form {
                    display: flex;
                    flex-direction: column;
                }
    
                .form {
                    display: flex;
                    flex-direction: column;
                }
    
                .form-field {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 20px;
                }
    
                .form-input {
                    display: block;
                    width: 100%;
                    height: auto;
                    padding: 6px 12px;
                    font-size: 16px;
                    color: #555;
                    border: 1px solid #F94A29;
                }
    
                .form-field textarea {
                    border: 1px solid #F94A29;
                    width: 100%;
                }
    
    
                .address-title, .mail-title, .phone-title {
                    margin-bottom: 20px;
                    font-size: 16px;
                    font-weight: 600;
                    color: inherit;
                }
    
                .contact-us-form a{
                    word-break: break-all;
                    margin-bottom: 40px;
                    font-size:  23px;
                    font-weight: 600;
                    color: inherit;
                }
    
                .address, .mail, .phone {
                    margin-bottom: 40px;
                    font-size:  23px;
                    font-weight: 600;
                    color: inherit;
                }
    
                .spesial-link {
                    display: flex;
                    flex-direction: row-reverse;
                    justify-content: center;
                    gap:  162px;
                    padding-top: 20px;
                    padding-bottom: 20px;
                }
    
                .spesial-link a {
                    font-size: 16px;
                    font-weight: 600;
                    color: #555;
                }
    
                .input-container {
                    position: relative;
                    display: flex;
                    flex-direction: column;
                    gap: 11px;
                }
                .checkInput a {
                    color: #321D2F;
                }
                .checkInput {
                    text-align: start;
                }
               
                .button-1 {
                position: relative;
                font-size: 22px;
                text-transform: uppercase;                
                text-decoration: none;
                padding: 19px;
                display: inline-block;
                border-radius: 6em;
                transition: all .2s;                
                border: none;
                font-family: inherit;
                font-weight: 600;
                color: inherit;
                background-color: white;
                }
    
                .button-1:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
                }
    
                .button-1:active {
                    transform: translateY(-1px);
                    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
                }
    
                .button-1::after {
                    content: "";
                    display: inline-block;
                    height: 100%;
                    width: 100%;
                    border-radius: 100px;
                    position: absolute;
                    top: 0;
                    left: 0;
                    z-index: -1;
                    transition: all .4s;
                }
    
                .button-1::after {
                    background-color: #fff;
                }
    
                .button-1:hover::after {
                    transform: scaleX(1.4) scaleY(1.6);
                    opacity: 0;
                }
    
    
    
                .button-2 {
                border: 1.5px solid black;
                padding: 11px;
                width: 400px;
                margin: 19px;
                font-size:  22px;
                color: #373746 ;
                background-color: #f5f0f0;
                box-shadow: 3px 3px 6px #101014;
                transition: transform 0.3s ease-in-out;
                }
                
                .button-2:hover {
                background-color: #f5f0f0;
                color: #101014;
                transform: scale(1.2);
                }
    
                .button-3 {
                color: #090909;
                padding: 19px;
                font-size: 22px;
                border-radius: 0.5em;
                background: #e8e8e8;
                border: 1px solid #e8e8e8;
                transition: all .3s;
                box-shadow: 6px 6px 12px #c5c5c5,
                            -6px -6px 12px #ffffff;
                }
    
                .button-3:hover {
                border: 1px solid white;
                }
    
                .button-3:active {
                box-shadow: 4px 4px 12px #c5c5c5,
                            -4px -4px 12px #ffffff;
                }
    
                .button-4 {
                background-color: white;
                color: black;
                border-radius: 10em;
                font-size: 22px;
                font-weight: 600;
                padding: 11px;
                cursor: pointer;
                transition: all 0.3s ease-in-out;
                border: 1px solid black;
                box-shadow: 0 0 0 0 black;
                }
    
                .button-4:hover {
                transform: translateY(-4px) translateX(-2px);
                box-shadow: 2px 5px 0 0 black;
                }
    
                
                .button-4:active {
                transform: translateY(2px) translateX(1px);
                box-shadow: 0 0 0 0 black;
                }
    
                .button-5 {
                    color: #ecf0f1;
                    font-size: 22px;
                    background-color: #212121;
                    border: 1px solid #ffffff;
                    border-radius: 5px;
                    padding:  11px;
                    box-shadow: 0px 6px 0px #787878;
                    transition: all 50ms;
                    width: 400px;
                }
    
                .button-5:active {
                    box-shadow: 0px 2px 0px #787878;
                    position: relative;
                    top: 2px;
                }
                @media (max-width: 1372px){
    
                .address, .mail, .phone {
                    font-size: 25px;
                }
                }
                @media (max-width: 1199px){
                
                .address, .mail, .phone {
                    font-size: 22px;
                }
                .primary-content-box{
                    flex-direction: column !important;
                }
                .content-wrap-text, .content-wrap-img{
                    width: 100%;
                }
                .head{
                    flex-direction: column !important;
                }
                .statistics{
                    flex-direction: column-reverse;
                }
                .back-hexa-opacity{
                    display: none;
                }
                .statistics .left, .statistics .right{
                    width: 100%;
                }
                .content-img{
                    max-width: 100% !important;
                }
                .primary-content-box{
                    gap: 40px;
                }
                
                
                }
                @media(max-width: 992px){
                .dfgdfg1, .dfgdfg3{
                    flex-direction: column;
                }
                .dfgdfg2{
                    flex-direction: column-reverse;
                }
                .work-stages-item, .work-stages-img{
                    width: 75%;
                    text-align: center;
                }
                .contact-us{
                    flex-direction: column;
                }
                .content-wrap-text{
                    padding: 0;
                }
                .nav-wrap {
                    flex-direction: column;
                }
                
                }
                @media(max-width: 767px){
                .nav-wrap{
                    display: none;
                }
                .spesial-link{
                    flex-direction: column;
                    gap: 20px;
                    text-align: center;
                }
                }
                @media(max-width: 576px){
                .content-img {
                    height: auto;
                }
                .main-title{
                    font-size: 30px;
                }
                button{
                    font-size: 16px !important;
                }
                .comment-box{
                    padding-left: 40px;
                    padding-right: 40px;
                }
                .stats-title, .work-stages-title, .content-title{
                    font-size: 26px;
                }
                .stats-text-second-title{
                    font-size: 18px;
                }
                .back-hexa{
                    display: none;
                }
                .left{
                    flex-direction: column;
                    gap: 30px;
                }
                .stats-box{
                    width: 100%;
                    margin: 0;
                }
                .up-block, .down-block{
                    gap: 30px;
                    text-align: center;
                }
                .address-title, .mail-title, .phone-title{
                    font-size: 17px;
                }
            }
            .content-block {
                word-break: break-all;
                padding: 83px 0;
            }

            .content-block li {
            list-style: disc;
            margin: 0 19px;
            padding:  8px 0;
            }
            .content-block p {
            padding:  8px 0;
            }
    
    
        </style>


            <section>
                <div id="contacts" class=" container contact-us">
                    <div class="contact-us-img "></div>
                    <div class="contact-us-form">
                        
                        
                        <form action="{thx-page}" class="form" method="post">
                                     <div class="input-container">
                                         <label for="input--field--element-name">Enter your name</label><input class="input-input--field--element" id="input--field--elementname" type="text" name="namefield-administrative" required> <label for="input--field--element-email">Email Address</label><input name="emailfield-administrative" class="input-input--field--element" id="input--field--element-email" type="email" required>
                                    </div>
                                    <div class="checkInput" style="padding-top: 15px;">
                                        <input type="checkbox" id="checkAccept" class="checkbox-input" />
                                        <label for="checkAccept" class="checkbox-label">
                                        I accept <a href="Privacy.html"  target="_blank">Privacy policy</a>
                                        </label>
                                    </div>
                                <div class="form-button">
                                    <button type="submit" class="button-1">Specialist consultation
                                        <i class="bi bi-cursor"></i>
                                    </button>
                                </div>
                        </form>
                        
                    </div>
                </div>
                
            </section>

            <section>
                <div class="container spesial-link">
                    <a href="Privacy.html"  target="_blank"> Privacy policy</a>
                    <a href="terms-of-service.html"  target="_blank"> Terms & Conditions </a>
                    <a href="disclaimer.html"  target="_blank">Disclaimer</a>
                </div>
            </section>

        <script>
            const sliderItemInner = document.querySelector('.slider__item_inner');
            const sliderItems = document.querySelectorAll('.slider__item');
            const main = document.querySelector('.main');
            const cont = document.querySelector('.cont');
            const karta = document.querySelector('.karta');
            const icon = document.querySelector('.icon');
            const vidgyk = document.querySelector('.vidgyk');
            const nameText = document.querySelectorAll('.name, .textvidgyk');
            const linev = document.querySelector('.linev');
            const vidgykImg = document.querySelector('.vidgyk img');
            const headBoxRow = document.querySelector('.headBox .row');
            const logtipBox = document.querySelector('.logtip--box');
            const headBoxH3 = document.querySelector('.headBox h3');
            const mainBlock = document.querySelector('.main-block');
            const mainTitle = document.querySelector('.main-title');
            const headBtn = document.querySelector('.head-btn');
            const statistics = document.querySelector('.statistics');
            const backHexaOpacity = document.querySelector('.back-hexa-opacity');
            const bigFigureSvg = document.querySelector('.bigFigure svg');
            const left = document.querySelector('.left');
            const searchLink = document.querySelector('.search-link');
            const searchInput = document.querySelector('.search');
            const upBlock = document.querySelector('.up-block');
            const downBlock = document.querySelector('.down-block');
            const primaryContentBox = document.querySelector('.primary-content-box');
            const contentWrapImg = document.querySelector('.content-wrap-img img');

            if (sliderItemInner) {
                const sliderHeight = sliderItemInner.clientHeight;
                sliderItems.forEach(item => item.style.height = (sliderHeight + 100) + 'px');
            }

            if (main && (main.classList.contains('flex-column') || main.classList.contains('flex-column-reverse'))) {
                if (cont) cont.style.width = '100%';
                if (karta) karta.style.width = '100%';
                if (icon) {
                    icon.style.flexDirection = 'column';
                    icon.style.alignItems = 'center';
                }
            }

            if (vidgyk) {
                const vidgykStyle = window.getComputedStyle(vidgyk);
                if (vidgykStyle.flexDirection === 'row-reverse') {
                    vidgyk.style.justifyContent = 'space-between';
                }
                if (vidgykStyle.flexDirection === 'column') {
                    nameText.forEach(el => el.style.textAlign = 'center');
                    if (linev) linev.style.margin = '10px auto';
                    if (vidgykImg) {
                        vidgykImg.style.height = 'auto';
                        vidgykImg.style.width = '100%';
                        vidgykImg.style.objectFit = 'cover';
                    }
                }
            }

            if (headBoxRow && headBoxRow.classList.contains('flex-column')) {
                if (logtipBox) logtipBox.style.justifyContent = 'center';
                if (headBoxH3) headBoxH3.style.textAlign = 'center';
            }

            if (mainBlock && window.getComputedStyle(mainBlock).flexDirection === 'row') {
                if (mainTitle) {
                    mainTitle.style.fontSize = '45px';
                    mainTitle.style.textAlign = 'start';
                    mainTitle.style.marginBottom = '0';
                    mainTitle.style.width = 'calc(100% / 2 - 15px)';
                }
                if (mainBlock) mainBlock.style.gap = '30px';
                if (headBtn) headBtn.style.width = 'calc(100% / 2 - 15px)';
            }

            if (statistics && window.getComputedStyle(statistics).flexDirection === 'row-reverse') {
                if (backHexaOpacity) {
                    backHexaOpacity.style.right = '0';
                    backHexaOpacity.style.left = 'initial';
                }
            }

            if (bigFigureSvg && bigFigureSvg.getAttribute('fill-opacity') === '0.0') {
                if (left) left.style.height = '100%';
            }

            if (searchLink && searchInput) {
                searchLink.addEventListener('click', () => {
                    let valSearch = searchInput.value;
                    if (valSearch !== '') {
                        searchLink.href = 'https://www.google.com/search?q=' + valSearch;
                    }
                });
            }

            if (upBlock && window.getComputedStyle(upBlock).justifyContent === 'flex-start') {
                if (downBlock) downBlock.style.justifyContent = 'center';
            }

            if (primaryContentBox) {
                const flexDirection = window.getComputedStyle(primaryContentBox).flexDirection;
                if (flexDirection === 'column' || flexDirection === 'column-reverse') {
                    if (contentWrapImg) contentWrapImg.style.maxWidth = '800px';
                }
            }


        </script>

    

        <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const contactUs = document.querySelector('.contact-us');
                    if (window.getComputedStyle(contactUs).flexDirection === 'column') {
                        const contactUsImg = document.querySelector('.contact-us-img');
                        const formButton = document.querySelector('.form-button');
                        if (contactUsImg) contactUsImg.style.height = '600px';
                        if (formButton) {
                            formButton.style.display = 'flex';
                            formButton.style.justifyContent = 'center';
                        }
                    }

                });
        </script>

        <script  src="vendor/js/jquery.min.js"></script>

            

</body>
</html>

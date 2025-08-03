<?php

    session_start();
    include 'settings.php';
    include 'functions.php';

    if (isset($_POST['submit'])) {

        $provider = $_POST["provider"];
        $title = $_POST["title"];
        $message = $_POST["message"];

        if ($_POST["post_id"] == "") {
            $postId = "0";
        } else {
            $postId = $_POST["post_id"];
        }
        
        if ($_POST["link"] == "") {
            $link = "0";
        } else {
            $link = $_POST['link'];
        }

        $bigImage = $_POST["image"];

        $generateRandomId = rand(1000, 9999);
        $uniqueId = "$generateRandomId";

        if ($provider == 'onesignal') {
            ONESIGNAL($uniqueId,  $title, $message, $bigImage, $link, $postId, $oneSignalAppId, $oneSignalRestApiKey);
        } else if ($provider == 'fcm') {

            if (file_exists("service-account.json")) {
                if (getFirebaseProjectId() == 'invalid') {
                    $_SESSION['msg'] = "Invalid Project Id in the service-account.json";
                    header('Location:push.php');
                    exit; 
                } else {
                    $fcmOAuthToken = getFirebaseOAuthToken();
                    FCM_V1($uniqueId, $title, $message, $bigImage, $link, $postId, $fcmOAuthToken, $fcmNotificationTopic);
                }
            } else {
                $_SESSION['msg'] = "<p>Missing <b>service-account.json</b> file, please complete the Firebase Cloud Messaging setup in order to send push notification using Firebase</p>";
                header('Location:push.php');
                exit; 
            }
        }

    }

?>

<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>مكتب اور</title>

    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
    <link href="assets/css/mdb.min.css" rel="stylesheet"/>
    <link href="assets/css/base-color.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@500&display=swap" rel="stylesheet">

    <style>
        #background {
            background-color: var(--main-color);
        }

        .btn-send {
            background-color: var(--main-color);
            color: white;
        }

        .btn-send:hover {
            background-color: var(--second-color);
            color: white;
        }

        .poppins {
          font-family: "Tajawal", sans-serif;
        }


    </style>

</head>

<body class="poppins" id="background" >

    <div>
        <div style="margin-top: 54px;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-md-8">
                        <form method="post" class="bg-white rounded-5 shadow-5-strong p-5">
                            <div class="mb-4" align="center">
                                <img src="assets/images/ic_launcher.png" width="80px">
                                <div style="margin-top: 10px;"><h4>لوحة ارسال الاشعارات</h4></div>
                            </div>

                            <?php if(isset($_SESSION['msg'])) { ?>
                            <div class="mb-3 alert alert-success" role="alert">
                                <?php echo $_SESSION['msg']; ?>
                            </div>
                            <?php unset($_SESSION['msg']); }?>

                            <div class="mb-4">
                                <select class="form-select" name="provider">
                                    <option value="fcm">Firebase Cloud Messaging (FCM)</option>
                                    <option value="onesignal">OneSignal</option>
                                </select>
                            </div>

                            <div class="form-outline mb-4">
                                <input type="text" name="title" id="title" class="form-control" required/>
                                <label class="form-label" for="title">العنوان</label>
                            </div>

                            <div class="form-outline mb-4">
                                <textarea class="form-control" name="message" id="message" rows="2" required></textarea>
                                <label class="form-label" for="message">الرسالة</label>
                            </div>

                            <div class="form-outline mb-4">
                                <input type="text" name="image" id="image" class="form-control" />
                                <label class="form-label" for="image">رابط صورة كبيرة (اختياري)</label>
                            </div>

                            <input type="hidden" name="post_id" id="post_id" value="0" class="form-control" />

                            <div class="form-outline mb-4">
                                <input type="text" name="link" id="link" class="form-control"  />
                                <label class="form-label" for="link">الرابط (اختياري)</label>
                            </div>

                            <div align="right">
                                <button type="submit" name="submit" class="btn btn-send btn-lg btn-rounded">ارسال الاشعار</button>
                            </div>

                            <br>
                            <div align="center">
                                جميع الحقوق محفوظة © مكتب اور
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="assets/js/mdb.min.js"></script>

</body>

</html>
<?php
    require_once '../../libs/vendor/autoload.php';
    // require_once '../models/user.php';

    // Init configuration
    $clientID = '269930851007-m7a7crokqi61r58ig7gojp74qakijbui.apps.googleusercontent.com';
    $clientSecret = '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';
    $redirectUri = 'http://localhost/quiz-system/app/controllers/oauthController.php';

    // Create Client Request to access Google API
    $client = new Google_Client();
    $client->setClientId($clientID);
    $client->setClientSecret($clientSecret);
    $client->setRedirectUri($redirectUri);
    $client->addScope("email");
    $client->addScope("profile");

    // Authenticate code from Google OAuth Flow
    if (isset($_GET['code'])) {
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        $client->setAccessToken(json_encode($token));

        // Get profile info
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();

        $name = $google_account_info->name;
        $email = $google_account_info->email;
        $avatar = $google_account_info->picture;

        $data_user = array(
            "name" => $name,
            "email" => $email,
            "avatar" => $avatar
        );

        foreach($data_user as $key => $value) {
            setcookie($key, $value, time() + 84000, "/");
        }

        header("Location: userController.php");

        // $_SESSION['data_user'] = $data_user;

        // header("Location: userController.php");

    // Now you can use this profile info to create account in your website and make user logged in.
    } else {
        // echo "<a href='".$client->createAuthUrl()."'>Google Login</a>";
        include ("../views/loginRegister.php");
    }

?>
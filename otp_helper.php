<?php
function otpCanResend($key, $cooldownSeconds = 60){
    $timeKey = $key . '_last_send_time';

    if(isset($_SESSION[$timeKey])){
        $remaining = $cooldownSeconds - (time() - $_SESSION[$timeKey]);
        if($remaining > 0){
            return [
                'allowed' => false,
                'remaining' => $remaining
            ];
        }
    }

    return [
        'allowed' => true,
        'remaining' => 0
    ];
}

function otpCreate($key, $data = [], $expirySeconds = 300){
    $_SESSION[$key . '_otp'] = rand(100000, 999999);
    $_SESSION[$key . '_data'] = $data;
    $_SESSION[$key . '_expiry'] = time() + $expirySeconds;
    $_SESSION[$key . '_attempts'] = 0;
    $_SESSION[$key . '_last_send_time'] = time();

    return $_SESSION[$key . '_otp'];
}

function otpExists($key){
    return isset($_SESSION[$key . '_otp'], $_SESSION[$key . '_data'], $_SESSION[$key . '_expiry']);
}

function otpVerify($key, $enteredOtp, $maxAttempts = 3){
    if(!otpExists($key)){
        return [
            'success' => false,
            'message' => 'Session expired. Please generate OTP again.'
        ];
    }

    if(time() > $_SESSION[$key . '_expiry']){
        otpClear($key);
        return [
            'success' => false,
            'message' => 'OTP expired. Please generate a new OTP.'
        ];
    }

    $_SESSION[$key . '_attempts'] = ($_SESSION[$key . '_attempts'] ?? 0) + 1;

    if($_SESSION[$key . '_attempts'] > $maxAttempts){
        otpClear($key);
        return [
            'success' => false,
            'message' => 'Maximum OTP attempts exceeded. Please generate OTP again.'
        ];
    }

    if(trim($enteredOtp) != $_SESSION[$key . '_otp']){
        $remainingAttempts = $maxAttempts - $_SESSION[$key . '_attempts'];
        return [
            'success' => false,
            'message' => 'Invalid OTP. Remaining attempts: ' . max(0, $remainingAttempts)
        ];
    }

    return [
        'success' => true,
        'message' => 'OTP verified successfully.',
        'data' => $_SESSION[$key . '_data']
    ];
}

function otpClear($key){
    unset($_SESSION[$key . '_otp']);
    unset($_SESSION[$key . '_data']);
    unset($_SESSION[$key . '_expiry']);
    unset($_SESSION[$key . '_attempts']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Password Reset OTP</title>

    <style>
        .container {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            margin: 20px auto;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
            font-family: Arial, sans-serif;
            color: #333;
        }
        .header {
            font-size: 22px;
            font-weight: bold;
            color: #1a73e8;
            margin-bottom: 15px;
        }
        .otp-box {
            font-size: 36px;
            font-weight: bold;
            color: #000;
            text-align: center;
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            letter-spacing: 5px;
            margin: 25px 0;
        }
        .footer {
            font-size: 13px;
            color: #777;
            margin-top: 20px;
            text-align: center;
        }
        .btn {
            background: #1a73e8;
            padding: 12px 20px;
            color: #fff;
            display: inline-block;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 10px;
        }
    </style>

</head>

<body style="background: #f0f2f5; padding: 20px;">
<div class="container">

    <div class="header">Password Reset OTP</div>

    <p>Hello,</p>

    <p>You requested to reset your password.  
       Please use the OTP below to proceed:</p>

    <div class="otp-box">{{ $otp }}</div>

    <p>This OTP is valid for <b>10 minutes</b>.</p>

    <p>If you didn't request this, simply ignore this email.</p>

    <div class="footer">
        © {{ date('Y') }} Your App Name. All rights reserved.
    </div>

</div>
</body>
</html>

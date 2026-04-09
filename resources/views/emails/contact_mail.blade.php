<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <style>
        body {
            background: #f4f4f7;
            font-family: Arial, sans-serif;
            padding: 20px;
            margin: 0;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h2 {
            color: #333333;
            margin-bottom: 20px;
            border-bottom: 2px solid #f36f21;
            padding-bottom: 10px;
        }

        .info-box {
            background: #fafafa;
            border-left: 4px solid #f36f21;
            padding: 12px 18px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .info-box p {
            margin: 0;
            font-size: 15px;
        }

        .label {
            font-weight: bold;
            color: #444444;
            display: inline-block;
            width: 90px;
        }

        .message-box {
            background: #fff4e8;
            border-left: 4px solid #f36f21;
            padding: 15px 18px;
            border-radius: 6px;
            margin-top: 20px;
        }

        .footer-text {
            margin-top: 25px;
            font-size: 13px;
            color: #888888;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="email-container">

        <h2>📩 New Contact Form Submission</h2>

        <div class="info-box">
            <p><span class="label">Name:</span> {{ $details['name'] }}</p>
        </div>

        <div class="info-box">
            <p><span class="label">Email:</span> {{ $details['email'] }}</p>
        </div>

        <div class="message-box">
            <p><strong>Message:</strong></p>
            <p style="margin-top: 8px; line-height: 1.6;">
                {{ $details['message'] }}
            </p>
        </div>

        <p class="footer-text">
            This email was sent automatically from the Reckon Website Contact Form.
        </p>

    </div>
</body>
</html>

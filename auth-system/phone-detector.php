<?php
$apiUrl = getenv('PYTHON_API_URL') ?: 'http://localhost:5000';

$result = null;
$error = null;
$phone = '';
$region = 'NG';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $region = trim($_POST['region'] ?? 'NG');

    if ($phone === '') {
        $error = 'Please enter a phone number.';
    } else {
        $payload = json_encode([
            'phone' => $phone,
            'region' => $region
        ]);

        $ch = curl_init($apiUrl . '/api/detect');

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 15
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            $error = 'Could not connect to Python API: ' . $curlError;
        } else {
            $decoded = json_decode($response, true);

            if (!$decoded || empty($decoded['success'])) {
                $error = $decoded['message'] ?? 'Unable to detect phone number.';
            } else {
                $result = $decoded['data'];
            }
        }
    }
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Phone Detector</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(0, 255, 255, 0.22), transparent 35%),
                radial-gradient(circle at bottom right, rgba(132, 90, 255, 0.28), transparent 35%),
                #07111f;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .hero,
        .card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 26px;
            padding: 35px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
        }

        .badge {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 999px;
            background: rgba(102, 227, 255, 0.15);
            border: 1px solid rgba(102, 227, 255, 0.4);
            color: #66e3ff;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 54px;
            line-height: 1;
            margin: 0 0 20px;
            letter-spacing: -2px;
        }

        .hero p {
            color: #b8c7dc;
            line-height: 1.7;
            font-size: 17px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 28px;
        }

        .feature {
            background: rgba(255,255,255,0.07);
            border-radius: 18px;
            padding: 16px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .feature strong {
            display: block;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .feature span {
            color: #aab8ca;
            font-size: 13px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #e7f1ff;
        }

        input,
        select {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.09);
            color: #ffffff;
            outline: none;
            font-size: 15px;
            margin-bottom: 16px;
        }

        select option {
            color: #111827;
        }

        input:focus,
        select:focus {
            border-color: #66e3ff;
            box-shadow: 0 0 0 4px rgba(102, 227, 255, 0.12);
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #66e3ff, #8effd2);
            color: #07111f;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
        }

        button:hover {
            transform: translateY(-1px);
        }

        .message {
            margin-top: 18px;
            padding: 14px;
            border-radius: 14px;
        }

        .error {
            background: rgba(255, 75, 92, 0.15);
            border: 1px solid rgba(255, 75, 92, 0.4);
            color: #ffd3d8;
        }

        .result {
            margin-top: 20px;
        }

        .status {
            padding: 16px;
            border-radius: 18px;
            background: rgba(255,255,255,0.1);
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: center;
        }

        .status-pill {
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 13px;
        }

        .valid {
            background: #35d399;
            color: #052013;
        }

        .invalid {
            background: #ff6b7a;
            color: #2b060b;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .detail {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 14px;
            border-radius: 16px;
        }

        .detail span {
            display: block;
            color: #9fb0c5;
            font-size: 12px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .detail strong {
            word-break: break-word;
        }

        @media (max-width: 850px) {
            .container {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 42px;
            }

            .features,
            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <section class="hero">
            <div class="badge">Enterprise Phone Intelligence</div>

            <h1>Detect Phone Numbers Instantly</h1>

            <p>
                Validate phone numbers, detect their country, carrier, format, and timezone
                using a Python API connected to your PHP dashboard.
            </p>

            <div class="features">
                <div class="feature">
                    <strong>PHP</strong>
                    <span>Frontend UI</span>
                </div>

                <div class="feature">
                    <strong>Python</strong>
                    <span>Detector API</span>
                </div>

                <div class="feature">
                    <strong>MySQL</strong>
                    <span>Database</span>
                </div>
            </div>
        </section>

        <section class="card">
            <form method="POST">
                <label for="phone">Phone Number</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= clean($phone) ?>"
                    placeholder="Example: 08031234567 or +2348031234567"
                >

                <label for="region">Default Region</label>
                <select id="region" name="region">
                    <option value="NG" <?= $region === 'NG' ? 'selected' : '' ?>>Nigeria</option>
                    <option value="US" <?= $region === 'US' ? 'selected' : '' ?>>United States</option>
                    <option value="GB" <?= $region === 'GB' ? 'selected' : '' ?>>United Kingdom</option>
                    <option value="GH" <?= $region === 'GH' ? 'selected' : '' ?>>Ghana</option>
                    <option value="ZA" <?= $region === 'ZA' ? 'selected' : '' ?>>South Africa</option>
                    <option value="KE" <?= $region === 'KE' ? 'selected' : '' ?>>Kenya</option>
                </select>

                <button type="submit">Analyze Number</button>
            </form>

            <?php if ($error): ?>
                <div class="message error">
                    <?= clean($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($result): ?>
                <div class="result">
                    <div class="status">
                        <div>
                            <span style="color:#9fb0c5;">International Format</span><br>
                            <strong><?= clean($result['international'] ?? '') ?></strong>
                        </div>

                        <div class="status-pill <?= !empty($result['valid']) ? 'valid' : 'invalid' ?>">
                            <?= !empty($result['valid']) ? 'VALID' : 'INVALID' ?>
                        </div>
                    </div>

                    <div class="details">
                        <div class="detail">
                            <span>E.164 Format</span>
                            <strong><?= clean($result['e164'] ?? '') ?></strong>
                        </div>

                        <div class="detail">
                            <span>National Format</span>
                            <strong><?= clean($result['national'] ?? '') ?></strong>
                        </div>

                        <div class="detail">
                            <span>Country</span>
                            <strong><?= clean($result['country'] ?? 'Unknown') ?></strong>
                        </div>

                        <div class="detail">
                            <span>Carrier</span>
                            <strong><?= clean($result['carrier'] ?? 'Unknown') ?></strong>
                        </div>

                        <div class="detail">
                            <span>Possible</span>
                            <strong><?= !empty($result['possible']) ? 'Yes' : 'No' ?></strong>
                        </div>

                        <div class="detail">
                            <span>Timezone</span>
                            <strong>
                                <?php
                                    if (!empty($result['timezone']) && is_array($result['timezone'])) {
                                        echo clean(implode(', ', $result['timezone']));
                                    } else {
                                        echo 'Unknown';
                                    }
                                ?>
                            </strong>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
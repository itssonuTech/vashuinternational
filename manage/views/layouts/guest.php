<?php
/** @var string $title */
/** @var string $appName */
/** @var string $content */
/** @var \Gl\Auth\Auth $auth */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= htmlspecialchars($title . ' · ' . $appName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= e(site_url('manage/assets/admin.css?v=dash16')) ?>">
    <link rel="stylesheet" href="<?= e(site_url('assets/css/custom-theme.css?v=lux3')) ?>">
    <style>
        :root {
            --brand-gold-primary: #8A6D3B;
            --brand-gold-accent: #D4AF37;
            --brand-gold-hover: #B89025;
            --brand-dark-base: #0D0D0D;
            --brand-dark-surface: #141414;
            --brand-dark-card: #181818;
            --brand-border: rgba(212, 175, 55, 0.28);
            --font-heading: 'Playfair Display', Georgia, serif;
            --font-body: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            height: 100%;
            width: 100%;
            font-family: var(--font-body);
            background-color: var(--brand-dark-base);
            color: #E6E6E6;
            overflow-x: hidden;
        }

        .luxury-admin-auth-wrap {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 30px 16px;
            background: radial-gradient(circle at 50% 35%, rgba(138, 109, 59, 0.16) 0%, rgba(13, 13, 13, 0.98) 75%),
                        linear-gradient(180deg, rgba(8, 8, 8, 0.85) 0%, rgba(13, 13, 13, 0.95) 100%),
                        url('<?= e(site_url('assets/images/logo/vashu-logo.png')) ?>') center/contain no-repeat;
            background-blend-mode: normal, normal, overlay;
        }

        /* Subtle glowing halo */
        .luxury-admin-auth-wrap::before {
            content: '';
            position: absolute;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 1;
        }

        .luxury-auth-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 430px;
            background: rgba(20, 20, 20, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--brand-border);
            border-radius: 18px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65), 0 0 25px rgba(212, 175, 55, 0.08);
            padding: 42px 34px 34px 34px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .luxury-auth-card:hover {
            border-color: rgba(212, 175, 55, 0.45);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.75), 0 0 35px rgba(212, 175, 55, 0.14);
        }

        .auth-brand-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-logo-img {
            height: 85px;
            width: auto;
            object-fit: contain;
            margin-bottom: 14px;
            filter: drop-shadow(0 4px 14px rgba(0, 0, 0, 0.65));
            transition: transform 0.3s ease;
        }

        .auth-logo-img:hover {
            transform: scale(1.04);
        }

        .auth-hotel-title {
            font-family: var(--font-heading);
            font-size: 21px;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            line-height: 1.25;
            margin-bottom: 6px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.85);
        }

        .auth-portal-badge {
            display: inline-block;
            font-size: 11px;
            font-family: var(--font-body);
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--brand-gold-accent);
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 20px;
            padding: 4px 14px;
            margin-top: 4px;
        }

        .auth-form-title {
            font-family: var(--font-heading);
            font-size: 19px;
            color: #F0EDE6;
            margin-bottom: 6px;
            font-weight: 600;
            text-align: left;
        }

        .auth-form-subtitle {
            font-size: 13px;
            color: #8C8C8C;
            margin-bottom: 22px;
            line-height: 1.5;
            text-align: left;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
            color: #C0C0C0;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-wrap .field-icon {
            position: absolute;
            left: 15px;
            color: var(--brand-gold-accent);
            font-size: 15px;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .input-icon-wrap input {
            width: 100%;
            height: 48px;
            padding: 0 44px 0 44px;
            background: rgba(14, 14, 14, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            font-family: var(--font-body);
            font-size: 14px;
            color: #FFFFFF;
            outline: none;
            transition: all 0.28s ease;
        }

        .input-icon-wrap input:focus {
            border-color: var(--brand-gold-accent);
            background: rgba(10, 10, 10, 0.95);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.25);
        }

        .input-icon-wrap input::placeholder {
            color: #555555;
            font-size: 13px;
        }

        .password-toggle-btn {
            position: absolute;
            right: 14px;
            background: transparent;
            border: none;
            color: #777777;
            font-size: 15px;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.25s ease;
        }

        .password-toggle-btn:hover {
            color: var(--brand-gold-accent);
        }

        /* Sign In Button */
        .btn-auth-submit {
            width: 100%;
            height: 48px;
            margin-top: 8px;
            background: linear-gradient(135deg, var(--brand-gold-primary) 0%, var(--brand-gold-accent) 100%);
            border: 1px solid var(--brand-gold-accent);
            border-radius: 8px;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #FFFFFF;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 18px rgba(138, 109, 59, 0.35);
            transition: all 0.3s ease;
        }

        .btn-auth-submit:hover {
            background: linear-gradient(135deg, var(--brand-gold-accent) 0%, var(--brand-gold-hover) 100%);
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.45);
            transform: translateY(-2px);
        }

        .btn-auth-submit:active {
            transform: translateY(0);
        }

        /* Error Banner */
        .auth-alert-error {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.45);
            color: #FF7B88;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
            animation: fadeIn 0.3s ease;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .auth-footer-link a {
            color: #8C8C8C;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .auth-footer-link a:hover {
            color: var(--brand-gold-accent);
            transform: translateX(-3px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .luxury-auth-card {
                padding: 30px 20px 24px 20px;
            }
            .auth-hotel-title {
                font-size: 18px;
            }
            .auth-logo-img {
                height: 72px;
            }
        }
    </style>
</head>
<body>
    <div class="luxury-admin-auth-wrap">
        <?= $content ?>
    </div>

    <script>
        function toggleAuthPassword() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('pwdEyeIcon');
            if (!pwdInput) return;
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Under Construction | Site Maintenance</title>
    <!-- CSRF Token - Required for Laravel POST requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Google Fonts for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #f6f9fc 0%, #eef2f5 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 2rem 1.5rem;
        }

        /* main container with subtle depth */
        .construction-container {
            max-width: 780px;
            width: 100%;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(2px);
            border-radius: 48px;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.2), 0 2px 6px rgba(0,0,0,0.02);
            overflow: hidden;
            transition: all 0.2s ease;
            border: 1px solid rgba(255,255,255,0.6);
        }

        /* RED LOGOUT BUTTON AREA - top bar with distinct design */
        .top-logout-bar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 1rem 2rem;
            background: rgba(255,255,255,0.5);
            border-bottom: 1px solid rgba(220, 38, 38, 0.15);
        }

        /* stylish red logout button: vibrant red, subtle shadows, interactive */
        .logout-btn {
            background: linear-gradient(105deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            padding: 0.65rem 1.6rem;
            border-radius: 60px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 6px 14px rgba(220, 38, 38, 0.25);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .logout-btn i {
            font-size: 1rem;
            transition: transform 0.2s;
        }

        .logout-btn:hover {
            background: linear-gradient(105deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(185, 28, 28, 0.35);
        }

        .logout-btn:active {
            transform: translateY(1px);
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
        }

        .logout-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* main content area: under construction theme */
        .under-construction-content {
            padding: 2.2rem 2rem 3rem 2rem;
            text-align: center;
        }

        /* animated icon/gear */
        .construction-icon {
            font-size: 5.5rem;
            color: #f97316;
            background: rgba(249, 115, 22, 0.12);
            width: 110px;
            height: 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
            border-radius: 50%;
            box-shadow: inset 0 0 0 2px rgba(249,115,22,0.2), 0 10px 20px -8px rgba(0,0,0,0.1);
        }

        .construction-icon i {
            filter: drop-shadow(2px 4px 8px rgba(0,0,0,0.1));
            animation: subtlePulse 2s infinite ease-in-out;
        }

        @keyframes subtlePulse {
            0% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 0.9; }
        }

        /* main heading */
        .main-message h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1f2937, #374151);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
            margin-bottom: 0.75rem;
        }

        .under-text {
            font-size: 1.2rem;
            color: #4b5563;
            font-weight: 500;
            background: #eef2ff40;
            display: inline-block;
            padding: 0.2rem 1rem;
            border-radius: 40px;
            backdrop-filter: blur(2px);
        }

        /* dynamic "page is under construction" big text */
        .construction-badge {
            margin: 1.8rem 0 1.2rem 0;
        }

        .badge-block {
            background: #fff9e8;
            border-left: 8px solid #f97316;
            border-radius: 28px;
            padding: 1rem 1.6rem;
            display: inline-flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }

        .badge-block span:first-child {
            font-weight: 700;
            font-size: 1.7rem;
            color: #c2410c;
        }

        .badge-block span:last-child {
            font-size: 1.7rem;
            font-weight: 600;
            color: #9a3412;
            letter-spacing: 0.5px;
        }

        /* description + progress simulation */
        .description {
            margin-top: 2rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #2d3a46;
            background: #f8fafc;
            padding: 1.3rem 1.8rem;
            border-radius: 32px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            border: 1px solid #e2e8f0;
        }

        .desc-text {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .desc-text i {
            color: #f97316;
            font-size: 1.3rem;
        }

        .progress-area {
            margin-top: 0.5rem;
        }

        .progress-bar-bg {
            background-color: #e2e8f0;
            border-radius: 40px;
            height: 10px;
            width: 100%;
            overflow: hidden;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
        }

        .progress-fill {
            width: 68%;
            height: 100%;
            background: linear-gradient(90deg, #f97316, #fdba74);
            border-radius: 40px;
            position: relative;
            animation: fillProgress 1.4s ease-out;
        }

        @keyframes fillProgress {
            from { width: 0%; }
            to { width: 68%; }
        }

        .progress-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 0.75rem;
            font-weight: 500;
            color: #5b6e8c;
        }

        .eta-message {
            font-size: 0.85rem;
            background: #f1f5f9;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        /* footer with subtle note */
        .footer-note {
            background: #ffffffcc;
            padding: 1rem 2rem;
            border-top: 1px solid #eef2ff;
            text-align: center;
            font-size: 0.75rem;
            color: #5b6b7c;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* responsive adjustments */
        @media (max-width: 560px) {
            .construction-container {
                border-radius: 32px;
            }
            .top-logout-bar {
                padding: 0.8rem 1.2rem;
            }
            .under-construction-content {
                padding: 1.8rem 1.2rem 2rem;
            }
            .main-message h1 {
                font-size: 1.8rem;
            }
            .badge-block span:first-child,
            .badge-block span:last-child {
                font-size: 1.3rem;
            }
            .construction-icon {
                width: 85px;
                height: 85px;
                font-size: 4rem;
            }
        }

        /* toast notification */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) scale(0.95);
            background: #1e293b;
            backdrop-filter: blur(12px);
            color: white;
            padding: 12px 28px;
            border-radius: 60px;
            font-weight: 500;
            font-size: 0.9rem;
            box-shadow: 0 15px 35px -10px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.2s, transform 0.2s;
            pointer-events: none;
            font-family: monospace;
            letter-spacing: 0.3px;
        }

        .toast-notification.show {
            opacity: 1;
            transform: translateX(-50%) scale(1);
            pointer-events: none;
        }

        .toast-notification i {
            font-size: 1.2rem;
            color: #f97316;
        }
    </style>
</head>
<body>

<div class="construction-container">
    <!-- TOP BAR: red logout button -->
    <div class="top-logout-bar">
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn" id="logoutActionBtn">
                <i class="fas fa-sign-out-alt"></i> 
                <span>Logout</span>
            </button>
        </form>
    </div>

    <!-- MAIN: under construction theme -->
    <div class="under-construction-content">
        <div class="construction-icon">
            <i class="fas fa-hard-hat"></i>
        </div>
        <div class="main-message">
            <h1>We're making things better</h1>
            <div class="under-text">
                <i class="fas fa-tools"></i>  Site upgrade in progress
            </div>
        </div>

        <!-- The phrase "The page is under construction" with style -->
        <div class="construction-badge">
            <div class="badge-block">
                <span>🚧</span>
                <span>The page is under construction</span>
                <span>🚧</span>
            </div>
        </div>

        <div class="description">
            <div class="desc-text">
                <i class="fas fa-cogs"></i>
                <span>Our developers are actively working on new features, performance, and a fresh look.</span>
                <i class="fas fa-code-branch"></i>
            </div>
            <div class="progress-area">
                <div class="progress-bar-bg">
                    <div class="progress-fill"></div>
                </div>
                <div class="progress-stats">
                    <span>🔄 Building components</span>
                    <span>68% complete</span>
                </div>
                <div class="eta-message">
                    <i class="far fa-clock"></i> Estimated relaunch: Q2 2026
                </div>
            </div>
            <div class="desc-text" style="font-size:0.9rem; color:#4c5a6b;">
                <i class="fas fa-envelope"></i>  Need urgent access? Contact support@example.com
            </div>
        </div>
    </div>

    <div class="footer-note">
        <span><i class="far fa-calendar-alt"></i> Maintenance window: March–June 2026</span>
        <span><i class="fas fa-shield-alt"></i> Security updates underway</span>
    </div>
</div>

<!-- toast container for logout feedback -->
<div id="logoutToast" class="toast-notification">
    <i class="fas fa-spinner fa-pulse"></i>
    <span>Logging out...</span>
</div>

<script>
    (function() {
        const logoutForm = document.getElementById('logoutForm');
        const logoutButton = document.getElementById('logoutActionBtn');
        const toastEl = document.getElementById('logoutToast');

        function showToastMessage(message, isError = false, showSpinner = true) {
            if (!toastEl) return;
            const iconSpan = toastEl.querySelector('i');
            const textSpan = toastEl.querySelector('span');
            
            if (showSpinner) {
                if (iconSpan) {
                    iconSpan.className = 'fas fa-spinner fa-pulse';
                    iconSpan.style.color = '#f97316';
                }
            } else if (isError) {
                if (iconSpan) {
                    iconSpan.className = 'fas fa-exclamation-triangle';
                    iconSpan.style.color = '#facc15';
                }
            } else {
                if (iconSpan) {
                    iconSpan.className = 'fas fa-check-circle';
                    iconSpan.style.color = '#f97316';
                }
            }
            
            if (textSpan) textSpan.innerText = message || (showSpinner ? 'Logging out...' : 'Logout successful!');
            toastEl.classList.add('show');
            
            setTimeout(() => {
                toastEl.classList.remove('show');
            }, 3000);
        }

        // Handle form submission with loading state
        if (logoutForm) {
            logoutForm.addEventListener('submit', function(e) {
                // Show loading toast
                showToastMessage('Logging out, please wait...', false, true);
                
                // Disable button to prevent double submission
                if (logoutButton) {
                    logoutButton.disabled = true;
                    const originalHTML = logoutButton.innerHTML;
                    logoutButton.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> <span>Logging out...</span>';
                    
                    // Store original HTML to restore if needed (though page will redirect)
                    logoutButton.setAttribute('data-original-html', originalHTML);
                }
                
                // The form will submit normally to the logout route
                // No need to preventDefault() - let it submit naturally
            });
        }

        // Optional: Show error if logout fails (this would require Ajax, but keeping it simple)
        // Check for logout error in URL parameters (if redirected back with error)
        if (window.location.search.includes('logout=error')) {
            showToastMessage('Logout failed. Please try again.', true, false);
            if (logoutButton) {
                logoutButton.disabled = false;
                const originalHTML = logoutButton.getAttribute('data-original-html');
                if (originalHTML) {
                    logoutButton.innerHTML = originalHTML;
                }
            }
        }
    })();
</script>
</body>
</html>
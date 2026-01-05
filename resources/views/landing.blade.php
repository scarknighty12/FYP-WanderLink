<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLink | Connecting Travelers</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Import Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <style>
        /* Floating SOS Button Styles */
        .floating-sos-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border-radius: 50%;
            border: none;
            box-shadow: 0 4px 20px rgba(220, 38, 38, 0.4);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .floating-sos-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(220, 38, 38, 0.6);
        }

        .floating-sos-btn svg {
            width: 35px;
            height: 35px;
            fill: white;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 4px 20px rgba(220, 38, 38, 0.4);
            }
            50% {
                box-shadow: 0 4px 40px rgba(220, 38, 38, 0.8);
            }
        }

        /* SOS Modal Styles */
        .sos-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .sos-modal-overlay.active {
            display: flex;
        }

        .sos-modal {
            background: white;
            border-radius: 16px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sos-modal-header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 20px 24px;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sos-modal-header h2 {
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sos-modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .sos-modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sos-modal-body {
            padding: 24px;
        }

        .sos-option-card {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sos-option-card:hover {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .sos-option-card.selected {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .sos-option-title {
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 8px;
            color: #1f2937;
        }

        .sos-option-desc {
            color: #6b7280;
            font-size: 14px;
        }

        .guest-sos-form {
            display: none;
            margin-top: 20px;
        }

        .guest-sos-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #374151;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #dc2626;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .form-error.show {
            display: block;
        }

        .sos-submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }

        .sos-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        .sos-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .sos-loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .sos-loading.active {
            display: block;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f4f6;
            border-top-color: #dc2626;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .sos-success {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .sos-success.active {
            display: block;
        }

        .success-icon {
            width: 60px;
            height: 60px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .success-icon svg {
            width: 30px;
            height: 30px;
            fill: white;
        }

        .sos-info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px 16px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 13px;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .floating-sos-btn {
                width: 60px;
                height: 60px;
                bottom: 20px;
                right: 20px;
            }

            .floating-sos-btn svg {
                width: 30px;
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <header class="header">
            <img src="{{ asset('images/wanderlink_logo.png') }}" alt="WanderLink Logo" class="logo">
            <h1 class="main-title">Welcome to <span>WanderLink</span>!</h1>
            <p class="tagline">Connecting Travelers, Creating Journeys</p>
        </header>

        <div class="buttons">
            <a href="/register" class="btn register-btn">Register</a>
            <a href="/login" class="btn login-btn">Login</a>
        </div>

        <section class="about">
            <h2>Why Use WanderLink?</h2>
            <p>
                WanderLink helps you connect with fellow travelers who share your destinations and interests.  
                Plan your trips together, split expenses easily, and make lifelong travel memories — all in one place.
            </p>

            <div class="features">
                <div class="feature-card">
                    <h3>🤝 Find Travel Buddies</h3>
                    <p>Connect with travelers heading to the same destination or sharing similar travel styles.</p>
                </div>
                <div class="feature-card">
                    <h3>📅 Smart Trip Planning</h3>
                    <p>Create and manage your itineraries collaboratively and save them to your devices.</p>
                </div>
                <div class="feature-card">
                    <h3>💰 Split Expenses Easily</h3>
                    <p>Track shared costs and balance payments automatically for a stress-free journey.</p>
                </div>
            </div>
        </section>

        <footer class="footer">
            <p>© 2025 WanderLink. All Rights Reserved.</p>
        </footer>
    </div>

    <!-- Floating SOS Button -->
    <button class="floating-sos-btn" onclick="openSOSModal()" aria-label="Emergency SOS">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
        </svg>
    </button>

    <!-- SOS Modal -->
    <div class="sos-modal-overlay" id="sosModal">
        <div class="sos-modal">
            <div class="sos-modal-header">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    Emergency SOS
                </h2>
                <button class="sos-modal-close" onclick="closeSOSModal()">&times;</button>
            </div>

            <div class="sos-modal-body">
                <!-- Initial Options -->
                <div id="sosOptions">
                    <p style="margin-bottom: 16px; color: #6b7280;">Choose an option to send an emergency alert:</p>

                    <div class="sos-option-card" onclick="selectOption('login')">
                        <div class="sos-option-title">I have a WanderLink account</div>
                        <div class="sos-option-desc">Login to use your saved emergency contacts</div>
                    </div>

                    <div class="sos-option-card" onclick="selectOption('guest')">
                        <div class="sos-option-title">Quick SOS (no account)</div>
                        <div class="sos-option-desc">Send a one-time emergency alert</div>
                    </div>
                </div>

                <!-- Guest SOS Form -->
                <div class="guest-sos-form" id="guestSosForm">
                    <div class="form-group">
                        <label for="guestName">Your Name *</label>
                        <input type="text" id="guestName" placeholder="Enter your full name">
                        <div class="form-error" id="nameError">Please enter your name</div>
                    </div>

                    <div class="form-group">
                        <label for="guestPhone">Phone Number (Optional)</label>
                        <input type="tel" id="guestPhone" placeholder="Enter your phone number">
                    </div>

                    <div class="form-group">
                        <label for="guestEmail">Emergency Contact Email *</label>
                        <input type="email" id="guestEmail" placeholder="email@example.com">
                        <div class="form-error" id="emailError">Please enter a valid email</div>
                    </div>

                    <div class="form-group">
                        <label for="guestMessage">Message (Optional)</label>
                        <textarea id="guestMessage" placeholder="Describe your emergency situation..."></textarea>
                    </div>

                    <button class="sos-submit-btn" onclick="submitGuestSOS()">
                        Send SOS Alert
                    </button>

                    <div class="sos-info-box">
                        <strong>Note:</strong> Your emergency contact will receive an email with your information immediately.
                    </div>
                </div>

                <!-- Loading State -->
                <div class="sos-loading" id="sosLoading">
                    <div class="spinner"></div>
                    <p>Sending SOS alert...</p>
                </div>

                <!-- Success State -->
                <div class="sos-success" id="sosSuccess">
                    <div class="success-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                    </div>
                    <h3 style="color: #10b981; margin-bottom: 8px;">SOS Sent Successfully!</h3>
                    <p style="color: #6b7280; margin-bottom: 16px;">Your emergency contact has been notified.</p>
                    <button class="sos-submit-btn" onclick="closeSOSModal()" style="margin-top: 0;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openSOSModal() {
            document.getElementById('sosModal').classList.add('active');
            resetModal();
        }

        function closeSOSModal() {
            document.getElementById('sosModal').classList.remove('active');
            resetModal();
        }

        function resetModal() {
            document.getElementById('sosOptions').style.display = 'block';
            document.getElementById('guestSosForm').classList.remove('active');
            document.getElementById('sosLoading').classList.remove('active');
            document.getElementById('sosSuccess').classList.remove('active');

            // Clear form
            document.getElementById('guestName').value = '';
            document.getElementById('guestPhone').value = '';
            document.getElementById('guestEmail').value = '';
            document.getElementById('guestMessage').value = '';

            // Clear errors
            document.querySelectorAll('.form-error').forEach(el => el.classList.remove('show'));
        }

        function selectOption(option) {
            if (option === 'login') {
                window.location.href = '/login';
            } else if (option === 'guest') {
                document.getElementById('sosOptions').style.display = 'none';
                document.getElementById('guestSosForm').classList.add('active');
            }
        }

        function validateForm() {
            let isValid = true;

            const name = document.getElementById('guestName').value.trim();
            const email = document.getElementById('guestEmail').value.trim();

            // Reset errors
            document.querySelectorAll('.form-error').forEach(el => el.classList.remove('show'));

            if (!name) {
                document.getElementById('nameError').classList.add('show');
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email || !emailRegex.test(email)) {
                document.getElementById('emailError').classList.add('show');
                isValid = false;
            }

            return isValid;
        }

        async function submitGuestSOS() {
            if (!validateForm()) {
                return;
            }

            const name = document.getElementById('guestName').value.trim();
            const phone = document.getElementById('guestPhone').value.trim();
            const email = document.getElementById('guestEmail').value.trim();
            const message = document.getElementById('guestMessage').value.trim();

            // Show loading
            document.getElementById('guestSosForm').classList.remove('active');
            document.getElementById('sosLoading').classList.add('active');

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                const response = await fetch('/sos/guest', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ name, phone, email, message })
                });

                const data = await response.json();

                if (data.success) {
                    document.getElementById('sosLoading').classList.remove('active');
                    document.getElementById('sosSuccess').classList.add('active');
                } else {
                    throw new Error(data.message || 'Failed to send SOS');
                }
            } catch (error) {
                document.getElementById('sosLoading').classList.remove('active');
                document.getElementById('guestSosForm').classList.add('active');
                alert('Error: ' + error.message);
            }
        }

        // Close modal on outside click
        document.getElementById('sosModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSOSModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSOSModal();
            }
        });
    </script>
</body>
</html>

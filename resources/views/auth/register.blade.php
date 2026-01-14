<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Gallery Foto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --secondary: #8e8e8e;
            --success: #10b981;
            --danger: #ef4444;
            --background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --border-color: #e5e7eb;
            --text-primary: #1a202c;
            --text-secondary: #64748b;
            --shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        body {
            background: var(--background);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        
        .register-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }
        
        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px -5px rgba(0, 0, 0, 0.15);
        }
        
        .logo-section {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .logo-circle::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: rotate 3s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .logo-text {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }
        
        .subtitle {
            color: var(--text-secondary);
            font-size: 16px;
            margin-bottom: 32px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            color: var(--text-primary);
            transition: all 0.3s ease;
            outline: none;
        }
        
        .form-input:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .form-input::placeholder {
            color: var(--text-secondary);
        }
        
        .form-textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            color: var(--text-primary);
            transition: all 0.3s ease;
            outline: none;
            resize: vertical;
            min-height: 80px;
        }
        
        .form-textarea:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .form-textarea::placeholder {
            color: var(--text-secondary);
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 24px;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        }
        
        .divider {
            text-align: center;
            margin: 32px 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border-color);
        }
        
        .divider span {
            background: white;
            padding: 0 16px;
            color: var(--text-secondary);
            font-size: 14px;
        }
        
        .login-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            font-size: 14px;
            margin-top: 8px;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                padding: 16px;
            }
            
            .register-card {
                padding: 32px 24px;
            }
            
            .logo-circle {
                width: 60px;
                height: 60px;
            }
            
            .logo-text {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-circle">
                    <span style="font-size: 32px;">📸</span>
                </div>
                <h1 class="logo-text">Gallery Foto</h1>
                <p class="subtitle">Join us! Create your photo gallery account</p>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Full Name Field -->
                <div class="form-group">
                    <label for="NamaLengkap" class="form-label">
                        <i class="fas fa-user" style="margin-right: 8px; color: var(--primary);"></i>
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        id="NamaLengkap" 
                        name="NamaLengkap" 
                        class="form-input" 
                        placeholder="Enter your full name"
                        value="{{ old('NamaLengkap') }}" 
                        required
                    >
                    @error('NamaLengkap') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Username Field -->
                <div class="form-group">
                    <label for="Username" class="form-label">
                        <i class="fas fa-at" style="margin-right: 8px; color: var(--primary);"></i>
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="Username" 
                        name="Username" 
                        class="form-input" 
                        placeholder="Choose a username"
                        value="{{ old('Username') }}" 
                        required
                    >
                    @error('Username') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="Email" class="form-label">
                        <i class="fas fa-envelope" style="margin-right: 8px; color: var(--primary);"></i>
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="Email" 
                        name="Email" 
                        class="form-input" 
                        placeholder="Enter your email"
                        value="{{ old('Email') }}" 
                        required
                    >
                    @error('Email') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Address Field -->
                <div class="form-group">
                    <label for="Alamat" class="form-label">
                        <i class="fas fa-map-marker-alt" style="margin-right: 8px; color: var(--primary);"></i>
                        Address (Optional)
                    </label>
                    <textarea 
                        id="Alamat" 
                        name="Alamat" 
                        class="form-textarea" 
                        placeholder="Enter your address"
                        rows="3"
                    >{{ old('Alamat') }}</textarea>
                    @error('Alamat') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="Password" class="form-label">
                        <i class="fas fa-lock" style="margin-right: 8px; color: var(--primary);"></i>
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="Password" 
                        name="Password" 
                        class="form-input" 
                        placeholder="Create a password"
                        required
                    >
                    @error('Password') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="Password_confirmation" class="form-label">
                        <i class="fas fa-lock" style="margin-right: 8px; color: var(--primary);"></i>
                        Confirm Password
                    </label>
                    <input 
                        type="password" 
                        id="Password_confirmation" 
                        name="Password_confirmation" 
                        class="form-input" 
                        placeholder="Confirm your password"
                        required
                    >
                    @error('Password_confirmation') 
                        <div class="error-message">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                    Create Account
                </button>

                <!-- Divider -->
                <div class="divider">
                    <span>OR</span>
                </div>

                <!-- Login Link -->
                <div style="text-align: center;">
                    <p style="color: var(--text-secondary); font-size: 14px;">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="login-link">
                            Sign in here
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

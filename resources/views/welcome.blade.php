<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel URL Shortener</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            position: relative;
        }
        
        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .bg-bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 15s infinite ease-in-out;
        }
        
        .bg-bubble:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .bg-bubble:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-delay: 2s;
        }
        
        .bg-bubble:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 40%;
            left: 5%;
            animation-delay: 4s;
        }
        
        .bg-bubble:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 70%;
            animation-delay: 6s;
        }
        
        .bg-bubble:nth-child(5) {
            width: 70px;
            height: 70px;
            top: 80%;
            left: 30%;
            animation-delay: 8s;
        }
        
        .bg-bubble:nth-child(6) {
            width: 90px;
            height: 90px;
            top: 50%;
            left: 90%;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0) scale(1);
                opacity: 0.3;
            }
            25% {
                transform: translateY(-20px) translateX(10px) scale(1.1);
                opacity: 0.5;
            }
            50% {
                transform: translateY(-40px) translateX(-10px) scale(0.9);
                opacity: 0.7;
            }
            75% {
                transform: translateY(-20px) translateX(-5px) scale(1.05);
                opacity: 0.4;
            }
        }
        
        /* Gradient Animation */
        @keyframes gradientShift {
            0% {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            25% {
                background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            }
            50% {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            }
            75% {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            }
            100% {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        }
        
        body {
            animation: gradientShift 20s ease infinite;
        }
        .url-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: slideUp 0.8s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .form-control, .btn {
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            transform: scale(1.02);
            border: 2px solid #667eea;
        }
        .btn-shorten {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            padding: 12px 40px;
            position: relative;
            overflow: hidden;
        }
        .btn-shorten:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-shorten:active {
            transform: translateY(0);
        }
        .short-url-result {
            animation: fadeInUp 0.6s ease-out;
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
            border-radius: 15px;
            padding: 15px 25px;
            margin-top: 20px;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .copy-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .copy-btn:hover {
            background: rgba(255,255,255,0.4);
            transform: scale(1.05);
        }
        @media (max-width: 576px) {
            .url-container {
                margin: 20px;
                padding: 30px 20px;
            }
            .form-control, .btn {
                font-size: 1rem;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <!-- Animated Background Elements -->
    <div class="animated-bg">
        <div class="bg-bubble"></div>
        <div class="bg-bubble"></div>
        <div class="bg-bubble"></div>
        <div class="bg-bubble"></div>
        <div class="bg-bubble"></div>
        <div class="bg-bubble"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="url-container p-5 text-center">
                    <h2 class="mb-4">
                        <i class="fas fa-link me-2 text-primary"></i>
                        URL Shortener
                    </h2>

                    <form action="/shorten" method="POST" id="shortenForm">
                        @csrf
                        <div class="input-group mb-4">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-globe text-muted"></i>
                            </span>
                            <input type="url"
                                   class="form-control px-4 py-3"
                                   name="url"
                                   placeholder="Enter your long URL here..."
                                   required>
                        </div>
                        <button type="submit" class="btn btn-shorten w-100 mb-4">
                            <i class="fas fa-magic me-2"></i>
                            Shorten URL
                        </button>
                    </form>

                    @if(session('short_url'))
                        <div class="short-url-result text-white">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <small class="d-block mb-1">Your Short URL:</small>
                                    <strong id="shortUrlText">{{ session('short_url') }}</strong>
                                </div>
                                <div class="col-4">
                                    <button class="btn copy-btn text-white w-100 py-2" onclick="copyToClipboard()">
                                        <i class="fas fa-copy me-1"></i>Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyToClipboard() {
            const shortUrl = document.getElementById('shortUrlText').textContent;
            navigator.clipboard.writeText(shortUrl).then(function() {
                const btn = event.target.closest('button');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
                btn.style.background = 'rgba(0,255,0,0.3)';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = '';
                }, 2000);
            });
        }

        // Form submission with loading state
        document.getElementById('shortenForm').addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Shortening...';
            btn.disabled = true;
        });
    </script>

</body>
</html>

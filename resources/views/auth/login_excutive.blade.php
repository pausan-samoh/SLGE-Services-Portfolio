<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SLGE</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <script src="https://kit.fontawesome.com/1bb5ad3a1b.js" crossorigin="anonymous"></script>
</head>

<body>
    <style>
        .bg-red-100 {
            background-color: #fee2e2;
            border: 1px solid #f87171;
            color: #b91c1c;
            padding: 0.75rem;
            margin: 1rem auto;
            border-radius: 0.5rem;
            width: 95%;
            font-size: 1rem;
            transition: opacity 0.5s, max-height 0.5s, margin 0.5s, padding 0.5s;
            overflow: hidden;
            max-height: 100px;
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
        }

        .bg-red-100 .fa-exclamation-triangle {
            margin-right: 0.75rem;
            color: #b91c1c;
            font-size: 1.2em;
        }

        .alert {
            font-size: 1.2em;
        }
    </style>

    @error('studentcode')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertBox = document.querySelector('.bg-red-100');
            if (alertBox) {
                alertBox.style.transition = 'opacity 0.5s, max-height 0.5s, margin 0.5s, padding 0.5s';
                alertBox.style.overflow = 'hidden';
                alertBox.style.maxHeight = alertBox.scrollHeight + 'px';
                setTimeout(() => {
                    alertBox.style.opacity = '0';
                    alertBox.style.maxHeight = '0';
                    alertBox.style.margin = '0';
                    alertBox.style.padding = '0';
                }, 4000);
                setTimeout(() => {
                    alertBox.style.display = 'none';
                }, 4500);
            }
        });
    </script>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 my-4 rounded w-[95%] mx-auto" role="alert">
        <i class="fa-solid fa-exclamation-triangle mr-3"></i><span class="alert">{{ $message }}</span>
    </div>
    @enderror

    @error('citizenid')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertBox = document.querySelector('.bg-red-100');
            if (alertBox) {
                alertBox.style.transition = 'opacity 0.5s, max-height 0.5s, margin 0.5s, padding 0.5s';
                alertBox.style.overflow = 'hidden';
                alertBox.style.maxHeight = alertBox.scrollHeight + 'px';
                setTimeout(() => {
                    alertBox.style.opacity = '0';
                    alertBox.style.maxHeight = '0';
                    alertBox.style.margin = '0';
                    alertBox.style.padding = '0';
                }, 4000);
                setTimeout(() => {
                    alertBox.style.display = 'none';
                }, 4500);
            }
        });
    </script>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 my-4 rounded w-[95%] mx-auto" role="alert">
        <i class="fa-solid fa-exclamation-triangle mr-3"></i><span class="alert">{{ $message }}</span>
    </div>
    @enderror
    <div class="login">
        <div class="container" id="container">
            <div class="arrow-text">
                <i class="fas fa-angle-right"></i>
                <div>Please type your ids and your password (WUPass)</div>
            </div>
            <form method="POST" action="{{ route('login_excutive.submit') }}" enctype="multipart/form-data">
                @csrf
                <h1 class="thead">Welcome!</h1>
                <div class="profile-icon">
                    <i class="fas fa-user-circle fa-5x"></i>
                </div>
                <span>Please log in to continue</span>
                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
                <div class="password-wrapper">
                    <input id="code" type="password" class="form-control @error('code') is-invalid @enderror" placeholder="Password" name="code" value="{{ old('code') }}" required autocomplete="code">
                    <i class="fa-regular fa-eye toggle-password" onclick="togglePassword(this)"></i>
                </div>
                <button type="submit" class="btnlogin">login</button>
                <div class="license">
                    <span class="text">Powered by</span>
                    <img src="{{ asset('img/logos/solgen/SOLGEN-02.png') }}" alt="" width="100px"
                        style="vertical-align: middle;">
                    <p class="assistance-text">For assistance with system access issues,<br>
                        please contact extension 72404</p>
                </div>
            </form>
        </div>
    </div>
    <script>
        function togglePassword(icon) {
            const input = icon.previousElementSibling;
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
    </div>
</body>

</html>
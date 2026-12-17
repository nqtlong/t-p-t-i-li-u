<!DOCTYPE html>
<html class="no-js">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Khách Sạn UTT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Free HTML5 Template by FREEHTML5.CO" />
    <meta name="keywords" content="hotel, utt" />
    <meta name="author" content="FREEHTML5.CO" />

    <!-- Facebook and Twitter integration -->
    <meta property="og:title" content="" />
    <meta property="og:image" content="" />
    <meta property="og:url" content="" />
    <meta property="og:site_name" content="" />
    <meta property="og:description" content="" />
    <meta name="twitter:title" content="" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:url" content="" />
    <meta name="twitter:card" content="" />
    <link rel="shortcut icon" href="favicon.ico">
    
    <link rel="stylesheet" href="{{ asset('font-end/page/css/superfish.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/cs-select.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/cs-skin-border.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/flexslider.css') }}">
    <link rel="stylesheet" href="{{ asset('font-end/page/css/style.css') }}">

    <link href="{{ asset('font-end/admin/css/metisMenu.min.css') }}" rel="stylesheet">
    <link href="{{ asset('font-end/admin/css/startmin.css') }}" rel="stylesheet">
    <link href="{{ asset('font-end/admin/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
    
    <style>
        .img2 {
            width: 550px;
            height: 450px;
            background-color: #3e3e3e;
            background-image: none;
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
        }

        /* Auth Dropdown Styles */
        .auth-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-dropdown {
            position: relative;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.1);
            border-color: #52d3aa;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 20px;
            transition: background 0.3s ease;
        }

        .user-info:hover {
            background: rgba(6, 247, 170, 0.1);
        }

        .user-name {
            color: #fff;
            font-weight: 500;
            font-size: 14px;
        }

        .dropdown-menu-custom {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            min-width: 220px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 10px;
            z-index: 1000;
                color: #333; /* thêm dòng này */

        }

        .dropdown-menu-custom.show {
            display: block;
        }

        .dropdown-menu-custom a {
            display: block;
            padding: 12px 20px;
    color: #333 !important; /* thêm dòng này để luôn hiện rõ chữ */
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        .dropdown-menu-custom a:hover {
            background: #f8f9fa;
            padding-left: 30px;
    color: #52d3aa !important;
        }

        .dropdown-menu-custom a:last-child {
            border-bottom: none;
            border-radius: 0 0 10px 10px;
        }

        .dropdown-menu-custom a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .btn-auth {
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            display: inline-block;
        }

        .btn-login {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
        }

        .btn-login:hover {
            background: #fff;
            color: #52d3aa;
        }

        .btn-register {
            background: #52d3aa;
            border: 2px solid #52d3aa;
            color: #fff;
        }

        .btn-register:hover {
            background: #fff;
            color: #52d3aa;
            border-color: #fff;
        }

        .logout-form {
            margin: 0;
            padding: 0;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 12px 20px;
            color: #dc3545;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #f8f9fa;
            padding-left: 30px;
        }
    </style>

    @yield('css')

</head>

<body>
    <div id="fh5co-wrapper">
        <div id="fh5co-page">
            <div id="fh5co-header">
                <header id="fh5co-header-section">
                    <div class="container">
                        <div class="nav-header">
                            <a href="#" class="js-fh5co-nav-toggle fh5co-nav-toggle"><i></i></a>
                            <h1 id="fh5co-logo"><a href="{{ route('website') }}">UTT</a></h1>
                            <nav id="fh5co-menu-wrap" role="navigation">
                                <ul class="sf-menu" id="fh5co-primary-menu">
                                    <li><a href="{{ route('website') }}">Trang chủ</a></li>
                                    <li>
                                        <a href="{{ route('booking') }}" class="fh5co-sub-ddown">Đặt phòng</a>
                                    </li>
                                    <li><a href="{{ route('lienhe') }}">Liên hệ</a></li>
                                    <li><a href="{{ route('gioithieu') }}">Giới thiệu</a></li>
                                    
                                    @auth
                                        <!-- Nếu đã đăng nhập -->
                                        <li><a href="{{ route('mybooking') }}"><i class="fa fa-shopping-cart"></i> My Booking</a></li>
                                       
                                        <li class="user-dropdown">
    <div class="user-info" onclick="toggleDropdown(this)">
        <img src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=52d3aa&color=fff' }}" 
             alt="Avatar" 
             class="user-avatar">
        <span class="user-name">{{ Auth::user()->name }}</span>
    </div>
    <div class="dropdown-menu-custom">
        <form action="{{ route('client.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa fa-sign-out"></i> Đăng Xuất
            </button>
        </form>
    </div>
</li>

                                    @else
                                        <!-- Nếu chưa đăng nhập -->
                                        <li class="auth-menu">
                                            <a href="{{ route('login') }}" class="btn-auth btn-login">
                                                <i class="fa fa-sign-in"></i> Đăng Nhập
                                            </a>
                                            <a href="{{ route('register') }}" class="btn-auth btn-register">
                                                <i class="fa fa-user-plus"></i> Đăng Ký
                                            </a>
                                        </li>
                                    @endauth
                                </ul>
                            </nav>
                        </div>
                    </div>
                </header>

            </div>
            <!-- end:fh5co-header -->

            @yield('content')

            <footer id="footer" class="fh5co-bg-color">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="copyright">
                                <p><small>&copy; 2025 Khách sạn UTT. <br>
                                        Thiết kế bởi <a href="#" target="_blank">Nhóm 10 - 23DKTPM1A</a></small></p>
                              
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <h2>Lối tắt</h2>
                                    <ul class="link">
                                        <li><a href="{{ route('website') }}">Trang chủ</a></li>
                                        <li><a href="{{ route('booking') }}">Đặt phòng</a></li>
                                        <li><a href="{{ route('lienhe') }}">Liên hệ</a></li>
                                        <li><a href="{{ route('gioithieu') }}">Giới thiệu</a></li>
                                        <li><a href="{{ route('admin.dangnhap') }}">Đăng nhập Admin</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h2>Nhận thông tin</h2>
                                    <p>Nhận thông tin khuyến mãi sớm nhất.</p>
                                    <form action="#" id="form-subscribe">
                                        <div class="form-field">
                                            <input type="email" placeholder="Nhập địa chỉ email" id="email">
                                            <input type="submit" id="submit" value="Gửi">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <ul class="social-icons">
                                <li>
                                    <a href="http://twitter.com"><i class="icon-twitter-with-circle"></i></a>
                                    <a href="http://facebook.com"><i class="icon-facebook-with-circle"></i></a>
                                    <a href="http://instagram.com"><i class="icon-instagram-with-circle"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        <!-- END fh5co-page -->

    </div>
    <!-- END fh5co-wrapper -->
    @yield('script')

    <!-- Javascripts -->
    <script src="{{ asset('font-end/page/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/hoverIntent.js') }}"></script>
    <script src="{{ asset('font-end/page/js/superfish.js') }}"></script>
    <script src="{{ asset('font-end/page/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/jquery.countTo.js') }}"></script>
    <script src="{{ asset('font-end/page/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/classie.js') }}"></script>
    <script src="{{ asset('font-end/page/js/selectFx.js') }}"></script>
    <script src="{{ asset('font-end/page/js/jquery.flexslider-min.js') }}"></script>
    <script src="{{ asset('font-end/page/js/custom.js') }}"></script>

    <script>
    function toggleDropdown(el) {
        const dropdown = el.parentElement.querySelector('.dropdown-menu-custom');
        dropdown.classList.toggle('show');
    }

    // Đóng dropdown khi click ra ngoài
    window.addEventListener('click', function(e) {
        const dropdowns = document.querySelectorAll('.dropdown-menu-custom');
        dropdowns.forEach(menu => {
            if (!menu.contains(e.target) && !menu.previousElementSibling.contains(e.target)) {
                menu.classList.remove('show');
            }
        });
    });
</script>


</body>

</html>
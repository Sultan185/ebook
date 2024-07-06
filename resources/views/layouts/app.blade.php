<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-aa+Gd6wAWg9rnGfA3/5z5tA2oE0zySS1xqK1FRh/Z11RcXxBw1wl81+0zJ+uSWPkgOw1YYK7r1Ufl4OnjCJx8g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Almarai">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-aa+Gd6wAWg9rnGfA3/5z5tA2oE0zySS1xqK1FRh/Z11RcXxBw1wl81+0zJ+uSWPkgOw1YYK7r1Ufl4OnjCJx8g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#0ed3cf">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Almarai">
    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel=”stylesheet” href=”css/bootstrap.css”>
    <link rel=”stylesheet” href=”css/bootstrap-responsive.css”>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{-- cssFiles --}}
    {{-- @vite('resources/css/app.css') --}}
    {{-- @vite('/node_modules/flag-icons/css/flag-icons.min.css') --}}
    {{-- @vite('resources/css/insert.css') --}}
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:weight@100;200;300;400;500;600;700;800&display=swap");

        .active-link::after {
            content: "•";
            /* Unicode bullet character */
            color: #1B3764;
            font-size: 24px;
            /* Adjust the font size as needed */
            display: block;
            text-align: center;
            margin-top: 0px;
            /* Adjust the vertical alignment as needed */
        }



        .book-card:hover {
            box-shadow: 0 0 10px rgba(19, 79, 164, 0.443);
            transform: scale(1.05);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .height {
            height: 100vh
        }

        .search {

            box-shadow: 0 0 40px rgba(51, 51, 51, .1)
        }

        .search input {
            height: 60px;
            text-indent: 25px;
            border: 2px solid #d6d4d4
        }

        .search input:focus {
            box-shadow: none;
            border: 2px solid blue
        }

        .search button {
            position: absolute;
            top: 5px;
            right: 5px;
            height: 50px;
            width: 110px;
            background: blue
        }

        .my-4 {
            margin-top: 20px;
            /* You can adjust this value to increase or decrease the spacing */
            margin-bottom: 20px;
            /* You can adjust this value to increase or decrease the spacing */
        }

        .dropdown-container {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            bottom: 0;
            background: white;
            border: 1px solid rgba(220, 225, 233, 0.45);
            border-top: none;
            border-radius: 0 0 4px 4px;
            z-index: 1;
        }

        .dropdown-item {
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown {
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
            display: inline-flex;
            position: relative;
        }




        #toggleDropdown {

            color: #fff;
            border: none;
            padding: 4px 8px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .container {
                margin-right: 20px;
            }
        }

        @media (max-width: 576px) {
            /* Adjust the styles for very small screens here */
        }

        .overflow-ellipsis {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            /* number of lines to show */
            -webkit-box-orient: vertical;
            white-space: nowrap;
            /* Prevent text from wrapping */
            text-overflow: ellipsis;
            /* Add ellipsis for overflow text */
        }
    </style>
</head>

<body style="background: #F6F8FC;">

    {{-- main nav --}}
    <nav class="navbar navbar-light justify-content-center bg-white">
        <ul class="nav justify-content-left" style="width: {{ Auth::check() ? '900px' : '1100px' }}">

            {{-- list button --}}
            <button class="navbar-toggler" type="button" data-toggle="collapse"
                data-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent"
                aria-expanded="false" aria-label="Toggle navigation"style=" margin-right: 20px;margin-left: -0px;">
                <span class="navbar-toggler-icon"id="dropdown-trigger"></span>
            </button>
            {{-- menu dropdown --}}
            <div class="dropdown-container" id="dropdown-menu">
                <div class="left-menu show" id="leftMenu">

                    <div class="left-menu-body"
                        style="background-color:rgb(255, 255, 255); width: 300px;height:900px; padding: 20px;">
                        <div id="block-topmenu" style="  text-align: right;">
                            <div class="left-menu-header d-flex align-items-center justify-content-start">
                                <button type="button" class="btn btn-close-menu" style="color: red;">
                                    ✖
                                </button>
                            </div>

                            <ul>
                                @auth
                                    <li class="nav-item" style="margin: 20px">
                                        <div><a href="/" data-drupal-link-system-path="node/1">@lang('Home')</a>
                                        </div>
                                    </li>
                                    <li class="nav-item" style="margin: 20px">

                                        <div><a href="{{ route('profile') }}"
                                                data-drupal-link-system-path="node/1">@lang('Profile')</a>
                                        </div>
                                    </li>
                                    <li class="nav-item" style="margin: 20px">
                                        <div><a href="{{ route('bestBooks') }}"
                                                data-drupal-link-system-path="node/1">@lang('My Books')</a>
                                        </div>
                                    </li>


                                @endauth


                                <li class="nav-item"style=" margin:20px ;">
                                    <a href="{{ route('books.create') }}" style="text-decoration: none;"
                                        data-drupal-link-system-path="add/book">@lang('Publish Book')</a>
                                </li>
                                <li class="nav-item"style=" margin:20px ;">
                                    <a href="{{ route('contact_us') }}"
                                        data-drupal-link-system-path="add/book">@lang('Contact Us')</a>
                                </li>
                                <li class="nav-item"style=" margin:20px ;">
                                    <a href="{{ route('about_us') }}"
                                        data-drupal-link-system-path="add/book">@lang('About Us')</a>
                                </li>
                                <li class="nav-item"style=" margin:20px ;">
                                    <a href="{{ route('get_my_cart') }}"
                                        data-drupal-link-system-path="add/book">@lang('Cart')</a>
                                </li>
                                <!-- Authentication Links -->
                                @guest
                                    @if (Route::has('login'))
                                        <li class="nav-item"style=" margin:20px ;">
                                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                        </li>
                                    @endif

                                    @if (Route::has('register'))
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                        </li>
                                    @endif
                                @else
                                    <li class="nav-item"style=" margin:20px ;">

                                        <div class="nav-item"style=" margin:20px ;" aria-labelledby="navbarDropdown">
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                                onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                                @lang('Logout')
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        </div>
                                    </li>
                                @endguest
                            </ul>
                        </div>
                        <div id="block-social">
                            <div class="social-media"
                                style=" margin-top: 60px;display: flex; align-items: center; justify-content: center; ">
                                <div class="nav-item"style=" margin: 15px ;">
                                    <a class="" target="_blank"
                                        href="https://api.whatsapp.com/send?phone=201552055656">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-23 -21 682 682.66669"
                                            width="20" height="20">
                                            <path
                                                d="M544.386719 93.007812c-59.875-59.945312-139.503907-92.9726558-224.335938-93.007812-174.804687 0-317.070312 142.261719-317.140625 317.113281-.023437 55.894531 14.578125 110.457031 42.332032 158.550781l-44.992188 164.335938 168.121094-44.101562c46.324218 25.269531 98.476562 38.585937 151.550781 38.601562h.132813c174.785156 0 317.066406-142.273438 317.132812-317.132812.035156-84.742188-32.921875-164.417969-92.800781-224.359376zm-224.335938 487.933594h-.109375c-47.296875-.019531-93.683594-12.730468-134.160156-36.742187l-9.621094-5.714844-99.765625 26.171875 26.628907-97.269531-6.269532-9.972657c-26.386718-41.96875-40.320312-90.476562-40.296875-140.28125.054688-145.332031 118.304688-263.570312 263.699219-263.570312 70.40625.023438 136.589844 27.476562 186.355469 77.300781s77.15625 116.050781 77.132812 186.484375c-.0625 145.34375-118.304687 263.59375-263.59375 263.59375zm144.585938-197.417968c-7.921875-3.96875-46.882813-23.132813-54.148438-25.78125-7.257812-2.644532-12.546875-3.960938-17.824219 3.96875-5.285156 7.929687-20.46875 25.78125-25.09375 31.066406-4.625 5.289062-9.242187 5.953125-17.167968 1.984375-7.925782-3.964844-33.457032-12.335938-63.726563-39.332031-23.554687-21.011719-39.457031-46.960938-44.082031-54.890626-4.617188-7.9375-.039062-11.8125 3.476562-16.171874 8.578126-10.652344 17.167969-21.820313 19.808594-27.105469 2.644532-5.289063 1.320313-9.917969-.664062-13.882813-1.976563-3.964844-17.824219-42.96875-24.425782-58.839844-6.4375-15.445312-12.964843-13.359374-17.832031-13.601562-4.617187-.230469-9.902343-.277344-15.1875-.277344-5.28125 0-13.867187 1.980469-21.132812 9.917969-7.261719 7.933594-27.730469 27.101563-27.730469 66.105469s28.394531 76.683594 32.355469 81.972656c3.960937 5.289062 55.878906 85.328125 135.367187 119.648438 18.90625 8.171874 33.664063 13.042968 45.175782 16.695312 18.984374 6.03125 36.253906 5.179688 49.910156 3.140625 15.226562-2.277344 46.878906-19.171875 53.488281-37.679687 6.601563-18.511719 6.601563-34.375 4.617187-37.683594-1.976562-3.304688-7.261718-5.285156-15.183593-9.253906zm0 0"
                                                fill-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="nav-item" style=" margin: 15px;">
                                    <a class="" target="_blank" href="https://facebook.com/kotobati">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                            height="20">
                                            <path
                                                d="M15.997 3.985h2.191v-3.816c-.378-.052-1.678-.169-3.192-.169-3.159 0-5.323 1.987-5.323 5.639v3.361h-3.486v4.266h3.486v10.734h4.274v-10.733h3.345l.531-4.266h-3.877v-2.939c.001-1.233.333-2.077 2.051-2.077z" />
                                        </svg>
                                    </a>
                                </div>
                                <div class="nav-item" style=" margin:15px ;">
                                    <a class="" target="_blank" href="https://instagram.com/kotobati">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512.00096 512.00096"
                                            width="20" height="20">
                                            <path
                                                d="M373.40625 0h-234.8125c-76.421875 0-138.59375 62.171875-138.59375 138.59375v234.816406c0 76.417969 62.171875 138.589844 138.59375 138.589844h234.816406c76.417969 0 138.589844-62.171875 138.589844-138.589844v-234.816406c0-76.421875-62.171875-138.59375-138.59375-138.59375zm108.578125 373.410156c0 59.867188-48.707031 108.574219-108.578125 108.574219h-234.8125c-59.871094 0-108.578125-48.707031-108.578125-108.574219v-234.816406c0-59.871094 48.707031-108.578125 108.578125-108.578125h234.816406c59.867188 0 108.574219 48.707031 108.574219 108.578125zm0 0" />
                                            <path
                                                d="M256 116.003906c-77.195312 0-139.996094 62.800782-139.996094 139.996094s62.800782 139.996094 139.996094 139.996094 139.996094-62.800782 139.996094-139.996094-62.800782-139.996094-139.996094-139.996094zm0 249.976563c-60.640625 0-109.980469-49.335938-109.980469-109.980469 0-60.640625 49.339844-109.980469 109.980469-109.980469 60.644531 0 109.980469 49.339844 109.980469 109.980469 0 60.644531-49.335938-109.980469-109.980469 109.980469zm0 0" />
                                            <path
                                                d="M399.34375 66.285156c-22.8125 0-41.367188 18.558594-41.367188 41.367188 0 22.8125 18.554688 41.371094 41.367188 41.371094s41.371094-18.558594 41.371094-41.371094-18.558594-41.367188-41.371094-41.367188zm0 52.71875c-6.257812 0-11.351562-5.09375-11.351562-11.351562 0-6.261719 5.09375-11.351563 11.351562-11.351563 6.261719 0 11.355469 5.089844 11.355469 11.351563 0 6.257812-5.09375-11.351562-11.355469 11.351562zm0 0" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @guest
                <div
                    style="margin-right: 8px;width: 150px;padding-left: 20px; padding-right: 20px; padding-top: 8px; padding-bottom: 8px; background: #FFCA42; border-radius: 4px; justify-content: center; align-items: center; gap: 8px; display: inline-flex">
                    <a href="{{ route('register') }}">
                        <div
                            style="text-align: right; color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">
                            @lang('New Account')</div>
                    </a>
                </div>
                <div
                    style="padding-left: 20px; padding-right: 20px; padding-top: 8px; padding-bottom: 8px; background: #1B3764; border-radius: 4px; border: 1px white solid; justify-content: center; align-items: center; gap: 8px; display: flex">
                    <a href="{{ route('login') }}">
                        <div
                            style="text-align: right; color: white; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">
                            @lang('login')</div>
                    </a>
                </div>
            @endguest
            {{-- language dropdown --}}
            <div class="dropdown"style="margin-right: 60px;">
                <button type="button" class="btn btn-link d-flex align-items-center dropdown-toggle"
                    id="languageDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    style="color: #1B3764;">
                    @if (app()->getLocale() == 'en')
                        <img src="{{ asset('images/united-states.png') }}" alt="" alt="US Flag"
                            class="flag-icon mr-2" style="width: 30px; height: 30px;" />
                        <span>@lang('English')</span>
                    @endif

                    @if (app()->getLocale() == 'ar')
                        <img src="{{ asset('images/egypt.png') }}" alt="" class="flag-icon mr-2"
                            style="width: 30px; height: 30px;" />
                        <span>@lang('Arabic')</span>
                    @endif
                </button>
                <div class="dropdown-menu" aria-labelledby="languageDropdown">
                    <a class="dropdown-item" href="{{ route('changeLang', 'en') }}">
                        <img src="{{ asset('images/united-states.png') }}" class="flag-icon mr-2"
                            style="width: 30px; height: 30px; margin-left: 13px;" />
                        English
                    </a>
                    <a class="dropdown-item" href="{{ route('changeLang', 'ar') }}">
                        <img src="{{ asset('images/egypt.png') }}" alt="Egypt Flag" class="flag-icon mr-2"
                            style="width: 30px; height: 30px; margin-left: 13px;" />
                        العربيه
                    </a>
                </div>
            </div>
            {{-- <span>cart</span> --}}
            {{-- search form --}}
            <div class="col " style="margin-top: 6px">
                <form class="form-group my-2 my-lg-0">
                    <div class="form-control mr-sm-2" data-toggle="modal" data-target="#myModal"
                        style="width: 350px; background: rgba(234.03, 235.56, 238, 0.60); border-radius: 32px; text-align: right;">
                        @lang('Find your book')</div>
                </form>
            </div>
            {{-- app name --}}
            <div class="col"style="display: flex;margin-left: 20px;align-items: center;">
                <a href="{{ route('books') }}" style="white-space: nowrap; text-decoration: none;">
                    <div
                        style="display: flex; align-items: center; color: #1B3764; font-size: 24px; font-family: Almarai; font-weight: 800; line-height: 32px;">
                        @lang('My Books')
                        <samp>
                            <img src="{{ asset('E-book.png') }}" style="max-width:45px;margin-left:2px;"
                                alt="">
                        </samp>
                    </div>
                </a>
            </div>

            {{-- search modal --}}
            @auth
                <div class="modal" id="myModal">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('find') }}" method="POST">
                                @csrf
                                <div class="row justify-content-center mt-5 mb-5">
                                    <div class="col-8">
                                        <div class="form-group">
                                            <input type="text" id="search" name="search" class="form-control"
                                                placeholder="@lang('Find your book')" autocomplete="off"
                                                style="font-size: 14px;" />
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="input-group-append"style="max-width: 40px;">
                                            <span class="input-group-text" style="background: white">
                                                <img src="{{ asset('images/icon.png') }}" alt="Search Icon"
                                                    width="14" height="14">
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </form>
                            <div id="result" style="display:none">
                                <ul class="list-group" id="memList"></ul>
                            </div>
                        </div>
                    </div>
                </div>


            @endauth
        </ul>
    </nav>
    {{-- routs nav --}}
    <ul class="nav justify-content-center"
        style="background: #F6F8FC; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08)">
        {{-- publish book button --}}
        <li class="nav-item" style=" margin-right: 10px;">
            @if (Auth::check() && Auth::user()->status === 'author')
                <a class="nav-link active" href="{{ route('get_my_cart') }}">
                    <button type="button" class="btn btn-outline"
                        style=" border-radius: 4px; border: 1px #1B3764 solid;">
                        <span style="float: right;margin-left: 5px;margin-top:2px">
                           <img src="{{ asset('images/icons8-cart-26.png') }}" alt="Search Icon" width="20px
                           " height="20px">
                        </span>
                        <span
                            style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">@lang('Cart')</span>
                    </button>
                </a>
            @endif

        </li>
        <li class="nav-item" style=" margin-right: 20px;">
            @if (Auth::check() && Auth::user()->status === 'author')
                <a class="nav-link active" href="{{ route('books.create') }}">
                    <button type="button" class="btn btn-outline"
                        style=" border-radius: 4px; border: 1px #1B3764 solid;">
                        <span style="float: right;margin-left: 5px;margin-top:2px">
                            <svg width="20px" height="20px" viewBox="0 0 1024 1024" class="icon"
                                version="1.1" xmlns="http://www.w3.org/2000/svg" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0" style="float: right; margin-left: 5px;">
                                </g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M511.3 191.8H94c-16.4 0-29.8 13.3-29.8 29.7l-0.8 644.3c0 16.5 13.3 29.8 29.8 29.8h306.1l8.3 16.3c5.1 10 15.3 16.3 26.6 16.3h156c10.9 0 20.9-6 26.2-15.5l9.3-17h304c16.4 0 29.8-13.3 29.8-29.8V221.6c0-16.4-13.3-29.8-29.8-29.8H511.3z"
                                        fill="#304b5a"></path>
                                    <path
                                        d="M517.8 189.4c-5.3 3.6-12.1 4.3-18 1.7-32.7-14.4-143.8-59.4-248.8-59.4H144.5c-10.2 0-18.5 8.3-18.5 18.5v666.6c0 10.2 8.3 18.5 18.5 18.5h328.3c5.4 0 10.5 2.3 14 6.4l8.8 10.1c7.3 8.4 20.3 8.5 27.7 0.3l9.8-10.7c3.5-3.9 8.5-6.1 13.7-6.1h328.8c10.2 0 18.5-8.3 18.5-18.5l0.9-666.6c0-10.3-8.3-18.6-18.5-18.6H764.2c0 0.1-155.6-4.1-246.4 57.8z"
                                        fill="#FFFFFF"></path>
                                    <path
                                        d="M511 894.1l-31.3-36c-3.5-4.1-8.6-6.4-14-6.4H126.6c-10.2 0-18.5-8.3-18.5-18.5V126.6c0-10.2 8.3-18.5 18.5-18.5H253c100.6 0 204.6 39 247.2 56.9 5.6 2.3 11.9 1.8 17-1.3 94.5-58.4 239.7-55.8 249.4-55.6h132.1c10.3 0 18.6 8.3 18.5 18.6l-1 706.6c0 10.2-8.3 18.5-18.5 18.5h-340c-5.2 0-10.2 2.2-13.7 6.1l-33 36.2z m-363-82.4h336c5.4 0 10.5 2.3 14 6.4 7.3 8.4 20.3 8.5 27.7 0.3l0.6-0.6c3.5-3.9 8.5-6.1 13.7-6.1h336.2l0.9-663.7H765.7c-1.6 0-159.7-3.5-242.2 59.7l-0.7 0.5c-5.5 4.2-13 5-19.3 2l-0.8-0.4C501 209 371.5 148 252.9 148H148v663.7z"
                                        fill="#9f9cb4"></path>
                                    <path d="M511.3 200.1v667.5" fill="#FFFFFF"></path>
                                    <path d="M491.3 200.1h40v667.5h-40z" fill="#9f9cb4"></path>
                                    <path
                                        d="M576 291.6h256v40H576zM576 443.1h256v40H576zM576 611.5h256v40H576zM191 291.5h256v40H191zM191 443.1h256v40H191zM191 611.5h256v40H191z"
                                        fill="#cdcdcd"></path>
                                </g>
                            </svg>
                        </span>
                        <span
                            style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">@lang('Publish Book')</span>
                    </button>
                </a>
            @endif

        </li>
        {{-- authors page --}}
        <li class="m-1 nav-item" style="margin-right: 40px;">
            <a class="nav-link {{ Request::is('authors*') ? 'active-link' : '' }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word"
                href="{{ route('authors') }}">
                @lang('Authors')
            </a>
        </li>
        {{-- categories page --}}
        <li class="m-1 nav-item" style="margin-right: 40px;">
            <a class="nav-link {{ Request::is('category*') ? 'active-link' : '' }}"
                href="{{ route('category') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">@lang('Categories')</a>
        </li>
        {{-- books page --}}
        <li class="m-1 nav-item" style="margin-right: 40px;">
            <a class="nav-link {{ Request::is('books*') ? 'active-link' : '' }}"
                href="{{ route('books') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">@lang('Books')</a>
        </li>
        {{-- best books page --}}
        <li class="m-1 nav-item" style="margin-right: 40px;">
            <a class="nav-link {{ Route::is('bestBooks*') ? 'active-link' : '' }}"
                href="{{ route('bestBooks') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                @lang('The Best')</a>
        </li>
        {{-- home page --}}
        <li class="m-1 nav-item" style="margin-right: 40px;">
            <a class="nav-link {{ Request::is('/*') ? 'active-link' : '' }}"
                href="{{ url('/') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                @lang('Home')</a>
        </li>
    </ul>
    @if (Session::has('successpayment'))
    <div class="alert alert-success text-center">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <p>{{ Session::get('successpayment') }}</p>
    </div>
@endif
    @yield('content')

    <footer class="text-center text-white"
        style="box-shadow: 0px 9px 27px rgba(27, 55, 100, 0.32);margin-top: 100px;background: #F6F8FC; background-image: url('{{ asset('images/footer.jpg') }}'); background-size: cover; background-position: center;">
        <!-- Grid container -->
        <div class="container p-4"style="max-width: 1080px;">
            <!-- Centered Card with a width of 1041px -->
            <div class="card mx-auto"
                style="margin-top: 30px; border-radius: 10px;background:  #1B3764;height: 250px;">
                <div class="card"style="border:#F6F8FC;background:  #1B3764;">
                    <div class="card-body">
                        <div
                            class="row"style="margin-top: 55px;justify-content: space-between; align-items: center; ">
                            <div class="col-md-8"style="max-width: 500px;">
                                <div class="card"style="height: 80px;border-radius: 0px;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <button class=" card-subtitle mb-2 text-muted"
                                                    style="width: 100%; height: 100%; padding-left: 40px; padding-right: 40px; padding-top: 12px; padding-bottom: 12px; background: #FFCA42; border: 1px #FFCA42 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex">اشتراك</button>
                                            </div>
                                            <div>
                                                <p class="card-text"
                                                    style="margin-top: -15px;text-align: right;color: #646E79;font-size: 16px;font-family: Almarai;font-weight: 400;line-height: 24px;letter-spacing: 0.50px;word-wrap: break-word">
                                                    @lang('Sign in with Google Account') </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <p
                                    class="card-text"style="text-align: center; color: white; font-size: 28px; font-family: Almarai; font-weight: 400; line-height: 36px; word-wrap: break-word">
                                    @lang('Join us to publish your writing')</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card mx-auto" style="border-radius: 0px;background:white;height:200px;border:#F6F8FC">
                <div class="card-body">

                    <div
                        style="width: 100%; height: 30%; justify-content: space-between; align-items: center; display: inline-flex">
                        <div style="justify-content: flex-start; align-items: center; gap:40px; display: flex">
                            <img style="width: 24px; height: 17px"src="{{ asset('images/youtube-black.svg') }}" />
                            <img style="width: 24px; height: 21px;"src="{{ asset('images/vimeo-black.svg') }}">
                            <img style="width: 24px; height: 20px;"src="{{ asset('images/twitter-black.svg') }}">
                            <img style="width: 24px; height: 24px;"src="{{ asset('images/facebook-black.svg') }}">
                        </div>
                        <div style="margin-left: 40px;width: 60%;height: 50%;align-items: center;">
                            @foreach ($pages as $page)
                                <a href="{{ route('page.show', $page->slug) }}"
                                    style="margin-left: 50px;width: 100px; height: 18px; color: #1B3764; font-size: 16px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                    {{ $page->title }} </a>
                            @endforeach
                        </div>
                    </div>
                    <div
                        style="margin-top:60px;margin-bottom:38px; width: 100%;  opacity: 0.20; background: #1B3764; border: 1px #1B3764 solid">
                    </div>
                    <div
                        style="width:100%; justify-content: space-between; align-items: flex-start; display: inline-flex">
                        <div style="justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex">
                            <div
                                style="text-align: right; color: #0A142F; font-size: 14px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                @lang('privacy policy')</div>
                            <div
                                style="text-align: right; color: #0A142F; font-size: 14px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                @lang('Terms of Service')</div>

                        </div>
                        <div
                            style="text-align: right;opacity: 0.75; color: #0A142F; font-size: 14px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                            ©{{ now()->format('Y') }} @lang('All rights reserved')
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
    </footer>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    {{-- script dropdown menu --}}
    <script>
        function toggleDropdown() {
            var dropdownMenu = document.getElementById("dropdownMenu");
            if (dropdownMenu.style.display === "none") {
                dropdownMenu.style.display = "block";
            } else {
                dropdownMenu.style.display = "none";
            }
        }
    </script>
    <script>
        const dropdownTrigger = document.getElementById("dropdown-trigger");
        const dropdownMenu = document.getElementById("dropdown-menu");

        dropdownTrigger.addEventListener("click", function() {
            if (dropdownMenu.style.display === "block") {
                dropdownMenu.style.display = "none";
            } else {
                dropdownMenu.style.display = "block";
            }
        });
        // Close the dropdown when clicking outside of it
        window.addEventListener("click", function(event) {
            if (event.target !== dropdownTrigger && event.target !== dropdownMenu) {
                dropdownMenu.style.display = "none";
            }
        });
    </script>

    <script src="{{ asset('vendor/smart-ads/js/smart-banner.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- ajax save book scripts --}}
    <script>
        $(document).ready(function() {
            var searchInput = $('#searchInput');
            var searchDropdown = $('#searchDropdown');
            var noResultsMessage = $('#noResultsMessage');

            searchInput.on('input', function() {
                var query = searchInput.val();

                // Replace this with the actual logic to fetch search results
                var results = searchBooks(query);

                if (results.length > 0) {
                    searchDropdown.show();
                    noResultsMessage.hide();
                } else {
                    searchDropdown.hide();
                    noResultsMessage.show();
                }

                // Update the results in the dropdown here
            });

            // Replace this function with your actual search logic
            function searchBooks(query) {
                // Implement your search logic here and return the results
                // For example, you can use AJAX to fetch results from your server
                // and return the results as an array.
            }
        });
        // save book
        $(document).on('click', '.submit', function() {
            const book_id = $(this).data('book-id');
            const book_route = $(this).data('book-route');
            const token = "{{ csrf_token() }}";

            const saveButton = $('#saveButton');
            const saveImage = $('#saveImage');

            $.ajax({
                url: book_route,
                type: 'POST',
                data: {
                    _token: token,
                    book_id: book_id
                },
                success: function(response) {
                    console.log(response);

                    // Update the button or UI based on the response
                    if (response.status === 'success') {
                        if (response.isSaved) {
                            // Book is saved
                            // Update the 'saveImage' source to the saved image
                            saveImage.attr('src', '{{ asset('images/save.png') }}');
                            alert("Book unsaved successfully!");
                        } else {
                            // Book is removed from saved
                            // Update the 'saveImage' source to the original save image
                            saveImage.attr('src', '{{ asset('images/bookmark.png') }}');
                            alert("Book saved successfully!");

                        }
                    }
                },
            });
        });

        $(document).on('click', '.submit1', function() {
            const button = $(this);
            const book_id1 = button.data('book-id1');
            const book_route1 = button.data('book-route');
            const token1 = "{{ csrf_token() }}";

            const saveImage1 = button.find('#saveImage1');

            $.ajax({
                url: book_route1,
                type: 'POST',
                data: {
                    _token: token1,
                    book_id: book_id1
                },
                success: function(response) {
                    console.log(response);
                    // Check if the user is authenticated


                    // Update the 'saveImage' source based on the response
                    if (response.status === 'success') {
                        if (response.isSaved) {
                            // Book is saved, set the image to the bookmark image
                            saveImage1.attr('src', '{{ asset('images/save.png') }}');
                            alert("Book unsaved successfully!");

                        } else {
                            // Book is removed from saved, set the image to the save image
                            saveImage1.attr('src', '{{ asset('images/bookmark.png') }}');
                            alert("Book saved successfully!");
                        }
                    }
                },
            });
        });
        //ajax rate
        // $(document).ready(function() {
        //     $("#reviewForm").submit(function(e) {
        //         e.preventDefault(); // Prevent the default form submission

        //         // Serialize the form data
        //         var formData = $(this).serialize();

        //         // Make an AJAX request
        //         $.ajax({
        //             type: "POST",
        //             url: $(this).attr('action'),
        //             data: formData,
        //             success: function(response) {
        //                 // Handle the response, e.g., show a success message
        //                 console.log(response);
        //                 alert("Rate submitted successfully!");

        //             },
        //             error: function(error) {
        //                 // Handle the error, e.g., show an error message
        //                 console.log(error);
        //             }
        //         });
        //     });
        // });

        //insert book
        $(document).ready(function() {
            // Listen for form submission
            $('#bookForm').submit(function(event) {
                event.preventDefault(); // Prevent the default form submission

                // Serialize the form data
                var formData = new FormData(this);

                // Make an Ajax request
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert("Book inserted Successfully");
                    },
                    error: function(xhr, status, error) {
                        // Handle errors here
                        // You can display an error message or log the error for debugging
                    }
                });
            });
        });
    </script>
    {{-- search ajax --}}
    <script type="text/javascript">
        $(document).ready(function() {
            $('#search').keyup(function() {
                var search = $('#search').val();

                if (search == "") {
                    $("#memList").html("");
                    $('#result').hide();
                } else {
                    $.get("{{ route('search') }}", {
                        search: search
                    }, function(data) {
                        $('#memList').empty().html(data);
                        $('#result').show();
                    });
                }
            });
        });

        function displayFileName(input) {
            var selectedFileName = "";
            if (input.files && input.files.length > 0) {
                selectedFileName = input.files[0].name;
            }
            document.getElementById("selectedFileName").textContent = "Selected file: " + selectedFileName;
        }

        function displayImageFileName(input) {
            var selectedImageFileName = "";
            if (input.files && input.files.length > 0) {
                selectedImageFileName = input.files[0].name;
            }
            document.getElementById("selectedImageFileName").textContent = "Selected image: " + selectedImageFileName;
        }
    </script>
    <script>
        function toggleReadMore(bookId) {
            var partialTitle = document.getElementById("partial-title-" + bookId);
            var fullTitle = document.getElementById("full-title-" + bookId);
            var button = document.getElementById("read-more-button-" + bookId);

            if (fullTitle.style.display === "none") {
                fullTitle.style.display = "inline";
                button.innerHTML = ".."; // Change the button text if needed.
            } else {
                fullTitle.style.display = "none";
                button.innerHTML = ".."; // Change the button text back to "..."
            }
        }
    </script>
</body>

</html>

@extends('layouts.app')
@section('content')
    <ul>
        <div class="container"
            style="max-width:1041px;height: 50px;background:white; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08); margin-top: 10px; display: flex; justify-content: flex-end;">
            <li class="nav-item"style=" ">
                <a class="nav-link"
                    href="#"style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    </a>
            </li>
            <li class="nav-item">
                <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                    style="margin-top: 15px;justify-content: flex-start;align-items: flex-start;gap: 4px;display: flex">
            </li>

            <li class="nav-item"style=" ">
                <a class="nav-link"
                    href="#" style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    @lang('Category')</a>
            </li>
            <li class="nav-item">
                <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                    style="margin-top: 15px;justify-content: flex-start;align-items: flex-start;gap: 4px;display: flex">
            </li>
            <li class="nav-item"style="">
                <a class="nav-link "
                    href="{{ url('/') }}"style=" color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 700; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    @lang('Home')</a>
            </li>
        </div>

    </ul>
    <style>
        .hevor {
            color: rgb(10, 9, 9);
        }
    </style>

    <br><br>

    <div class="container d-flex flex-wrap sultan justify-content-center"
        style="margin: auto; max-width: 1191px; gap: 37px;border-radius: 4px; border: 1p whitesolid">
        @if ($books->isEmpty())
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="d-flex flex-column align-items-center">
                            <img src="{{ asset('images/Rename.gif') }}" alt="Empty Page Image"
                                class="img-fluid rounded mt-4">
                            <p class="text-muted mt-3" style="font-size: 22px; font-family: Almarai; font-weight: 400;">
                                @lang('There is no data')</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
    <x-card :books="$books"  />

    @endif
    </div>
@endsection


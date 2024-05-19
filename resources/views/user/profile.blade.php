@extends('layouts.app')
@section('content')
    <div class="container mt-5">
        @if(session('success'))
        <div class="alert alert-info" role="alert">
            {{ session('success') }}
        </div>
    @endif
        <div class="row justify-content-center">
            <div class="col-md-3 mb-4">
                <div class="card p-4">
                    <div class="text-center ">
                        <div class="row  justify-content-center">
                            <img src="{{ auth()->user()->avatarUrl }}" alt="User Avatar" class="rounded-circle">
                        </div>
                        <h5 class="mt-3"
                            style="color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                            {{ auth()->user()->name }}</h5>
                    </div>
                    <ul class="list-group mt-4 justify-content-left align-items-left">
                        <li class="list-group-item">
                            <a href="{{ route('profile') }}">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/Variant6.svg') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('Personal page') </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="{{ route('bestBooks') }}">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/bookmark.png') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('My library') </div>

                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="{{ route('Books.rated') }}">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/stars.svg') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('My reviews') </div>

                                    </div>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="{{ route('setting') }}">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/Vector.svg') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('Edit account') </div>
                                    </div>
                                </div>
                            </a>
                        </li>

                        {{-- ChangPassword --}}
                        <!-- Button trigger modal -->
                        <button type="button" style="" data-toggle="modal"
                            data-target="#exampleModalCenter">
                            <li class="list-group-item">
                                <div href="{{ route('setting') }}">
                                    <div class="row d-flex justify-content-center align-items-center">
                                        <div
                                            style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                            <div
                                                style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                                <img src="{{ asset('images/Vector.svg') }}"
                                                    alt=""style="width: 20.25px; height: 20.25px;">
                                            </div>
                                            <div
                                                style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                                @lang('Change Password') </div>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </button>

                        <!-- Modal -->
                        <div class="modal fade" class="btn btn-" id="exampleModalCenter" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLongTitle"> Check Password</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="modal-body">
                                            <form action="{{ route('changePassword' ,auth()->user()->id) }}" method="post">
                                                @csrf
                                                <!-- Input field for password -->
                                                <div class="form-group">
                                                    <label for="password"> Old Password:</label>
                                                    <input type="password" id="password" name="password"
                                                        class="form-control" required>
                                                </div>
                                                <!-- Submit button -->
                                                <button type="submit" class="btn btn">Submit</button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>



                        {{--
                        <li class="list-group-item">
                            <a href="{{ route('checkPsswrd', auth()->user()->id ) }}">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/Vector.svg') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang("Change Password")  </div>
                                    </div>
                                </div>
                            </a>
                        </li> --}}

                        <li class="list-group-item">
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="row d-flex justify-content-center align-items-center">
                                    <div
                                        style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-end; gap: 10px; display: inline-flex">
                                        <div
                                            style="width: 27px; height: 27px; padding: 3.38px; justify-content: center; align-items: center; display: flex">
                                            <img src="{{ asset('images/logout.svg') }}"
                                                alt=""style="width: 20.25px; height: 20.25px;">
                                        </div>
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('Logout') </div>

                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card p-4">
                    <h2
                        class="text-center mb-4"style="text-align: right; color: #1B3764; font-size: 22px; font-family: Almarai; font-weight: 700; word-wrap: break-word">
                        @lang('Personal page') </h2>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="col-md-4 mb-4">
                            <a href="{{ route('Books.rated') }}" class="text-center card-link">
                                <div class="card p-4">
                                    <div class="row d-flex justify-content-center align-items-center">
                                        <h5
                                            class="mb-3"style="margin-top: 10px;margin-bottom: 20px; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('My reviews')</h5>
                                        <img src="{{ asset('images/ph_books-bold.svg') }}" alt="">
                                    </div>
                                    <p
                                        style="color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                        {{ $ratedBooksCount }} @lang('review')</p>

                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-4">
                            <a href="{{ route('bestBooks') }}" class="text-center card-link">
                                <div class="card p-4">
                                    <div class="row d-flex justify-content-center align-items-center">
                                        <h5
                                            class="mb-3"style="margin-top: 10px;margin-bottom: 20px; color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                            @lang('My library')</h5>
                                        <img src="{{ asset('images/ph_books-bold.svg') }}" alt="">
                                    </div>
                                    <p
                                        style="color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                        {{ $savedBooksCount }} @lang('book')</p>

                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('content')
    <div style="display: flex; justify-content: center; align-items: center; min-height: 130vh;">
        <div
            style="width: 686px;height: 550px;background: white;box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08);border-radius: 8px;border: 1px rgba(220, 225, 233, 0.40) solid">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div style="padding: 10px;">
                    <div
                        style="margin-top: 20px;text-align: center;color: #1B3764;font-size: 23px;font-family: Almarai;font-weight: 700;line-height: 24px;letter-spacing: 0.50px;word-wrap: break-word">
                        Edit account</div>
                    <!--  Image Field -->

                    <div style="margin-top: 30px;margin-left: 260px;width: 100%;height: 100%;position: relative">

                            <img src="{{ auth()->user()->avatarUrl }}" alt="User Avatar"
                                style="width: 140px; height: 140px; left: 0px; top: 0px; position: absolute; background: linear-gradient(0deg, #D9D9D9 0%, #D9D9D9 100%); border-radius: 9999px">

                        <label
                            style=" background-color:#D9D9D9;width: 30px; height: 30px; left: 111px; top: 95px;position: absolute; background: #F6F8FC; border-radius: 9999px ">
                            <input type="file" id="avatar" name="avatar"  class="hidden">
                            <div type="file" name="image"
                                style="width: 18px; height: 18px; left: 6px; top: 8px; position: absolute">

                                <img src="{{ asset('images/edit.svg') }}" alt=""
                                    style="width: 13.50px; height: 13.50px; left: 1.80px; top: 0px; position: absolute; ">
                            </div>
                        </label>
                    </div>
                    {{-- Name Field --}}
                    <div style="margin-top: 190px;margin-left: 60px;margin-right: 60px;">
                        <label for="name"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Name') }}</label>
                        <input input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ auth()->user()->name }}" required autocomplete="name" autofocus
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div style="margin-top: 50px; margin-left: 60px; margin-right: 60px;">
                        <label for="email"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Email Address') }}
                        </label>
                        <input inputid="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ auth()->user()->email }}" required autocomplete="email"
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    {{-- <div style="margin-top: 50px; margin-left: 60px; margin-right: 60px;">
                        <label for="password"
                            style="color: #000000; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Password') }}
                        </label>
                        <input input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password" value=""
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password Confirmation Field -->
                    <div style="margin-top: 50px; margin-left: 60px; margin-right: 60px">
                        <label for="password-confirm"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Confirm Password') }}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password" value=""
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                    </div> --}}

                    <!-- Submit Button -->
                    <div style="margin-top: 30px; margin-left: 60px; margin-right: 60px">
                        <button type="submit"
                            style="width: 100%; padding: 12px; background: #1B3764; border-radius: 32px; border: none; color: white; font-size: 16px; font-family: Almarai; font-weight: 700; text-transform: uppercase; letter-spacing: 0.32px; word-wrap: break-word">Save
                            Changes</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection

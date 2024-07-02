@extends('layouts.app')
@section('content')
    <div style="display: flex; justify-content: center; align-items: center; min-height:80vh;">
        <div
            style="width: 686px; height: 610px; background: white; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08); border-radius: 8px; border: 1px rgba(220, 225, 233, 0.40) solid">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div style="padding: 10px;">
                    <div
                        style="text-align: center; color: #1B3764; font-size: 23px; font-family: Almarai; font-weight: 700; line-height: 50px; letter-spacing: 0.50px; word-wrap: break-word">
                        {{ __('Register') }}</div>
                    <!-- Name Field -->
                    <div style="margin-top: 10px; margin-left: 60px; margin-right: 60px;">
                        <label for="name"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Name') }}</label>
                        <input input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div style="margin-top: 10px; margin-left: 60px; margin-right: 60px;">
                        <label for="email"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Email Address') }}
                        </label>
                        <input inputid="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email"
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div style="margin-top: 10px; margin-left: 60px; margin-right: 60px;">
                        <label for="password"
                            style="color: #000000; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Password') }}
                        </label>
                        <input input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password"
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password Confirmation Field -->
                    <div style="margin-top: 10px; margin-left: 60px; margin-right: 60px">
                        <label for="password-confirm"
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Confirm Password') }}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password"
                            style="width: 100%; padding: 12px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid;">
                    </div>

                    <!-- Status Field -->
                    <div style="margin-top: 10px; margin-left: 60px; margin-right: 60px;">
                        <label
                            style="color: #171214; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 18px; word-wrap: break-word">{{ __('Status') }}</label>
                        <div>
                            <input type="radio" id="status-user" name="status" value="user" checked>
                            <label for="status-user">{{ __('User') }}</label>
                        </div>
                        <div>
                            <input type="radio" id="status-author" name="status" value="author">
                            <label for="status-author">{{ __('Author') }}</label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div style="margin-top: 20px; margin-left: 60px; margin-right: 60px">
                        <button type="submit"
                            style="width: 100%; padding: 12px; background: #1B3764; border-radius: 32px; border: none; color: white; font-size: 16px; font-family: Almarai; font-weight: 700; text-transform: uppercase; letter-spacing: 0.32px; word-wrap: break-word">{{ __('Register') }}</button>
                    </div>
                </div>
                <div
                    style="align-self: stretch; height: 171px; padding-bottom: 15px; flex-direction: column; justify-content: center; align-items: center; display: flex">
                    <div
                        style="flex-direction: column; justify-content: center; align-items: center; gap: 28px; display: flex">
                        <div><span
                                style="color: #646E79; font-size: 14px; font-family: Almarai; font-weight: 400; line-height: 21px; word-wrap: break-word">
                                {{ __('You already have an account!') }} </span><a href="{{ route('login') }}">
                                <span
                                    style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 21px; word-wrap: break-word">@lang('Login')</span>
                            </a></div>
                        <div
                            style=" margin-top: 5px; justify-content: flex-start; align-items: center; gap: 28px; display: inline-flex">
                            <div style="width: 144px; height: 0px; border: 0.60px #DCE1E9 solid"></div>
                            <div
                                style=" text-align: center; color: #646E79; font-size: 14px; font-family: Almarai; font-weight: 700; word-wrap: break-word">
                                @lang(' or')</div>
                            <div style="width: 144px; height: 0px; border: 0.60px #DCE1E9 solid"></div>
                        </div>
                        <div style="width: 255px; height: 54px; position: relative ;margin-top: 10px;">
                            <div
                                style="width: 255px; height: 54px; left: 0px; top: 0px; position: absolute; background: #F6F8FC; border-radius: 6px margin-top: 10px;">
                            </div>
                            <div
                                style="width: 186px; height: 20px; left: 24px; top: 17px; position: absolute; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex">
                                <a href="">
                                    <div
                                        style="text-align: center; color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; word-wrap: break-word">
                                        {{ __('Register through Google') }}</div>
                                </a>
                                <div style="width: 20px; height: 20px; position: relative">
                                    <div
                                        style="width: 9.79px; height: 9.37px; left: 10.20px; top: 8.15px; position: absolute; background: #4285F4">
                                    </div>
                                    <div
                                        style="width: 15.86px; height: 7.99px; left: 1.09px; top: 11.94px; position: absolute; background: #34A853">
                                    </div>
                                    <div
                                        style="width: 4.40px; height: 9px; left: 0px; top: 5.44px; position: absolute; background: #FBBC05">
                                    </div>
                                    <div
                                        style="width: 15.93px; height: 7.99px; left: 1.09px; top: 0px; position: absolute; background: #EB4335">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

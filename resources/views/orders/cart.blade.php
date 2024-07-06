@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="container" style="max-width:1041px;height: 50px; margin-top: 10px;">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container" style="max-width:1041px;height: 50px; margin-top: 10px;">
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        </div>
    @endif
    <ul>
        <div class="container"
            style="max-width: 1041px; height: 50px; background: white; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08); margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
            <ul style="display: flex; list-style-type: none; padding: 0; margin: 0;">

                <li class="nav-item checkout-link">
                    <a class="nav-link"
                        style="color: #1B3764; font-size: 18px; font-family: Almarai; font-weight: 700; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word; display: inline-block;"
                        href="{{ url('/checkout') }}">@lang('Checkout')</a>
                    <img src="http://127.0.0.1:8000/images/icons8-arrow-48.png" alt="Checkout Image"
                        style="margin-left: -10px; height: 24px; display: inline-block; vertical-align: middle;">
                </li>
                <style>
                    .checkout-link:hover {
                        color: #EBBB3F;
                        /* Change text color on hover */
                    }
                </style>
            </ul>

            <ul style="display: flex; list-style-type: none; padding: 0; margin: 0;">
                <li class="nav-item">
                    <a class="nav-link"
                        style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word;"
                        href="{{ url('/carts') }}">@lang('Carts')</a>
                </li>
                <li class="nav-item">
                    <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                        style="margin-top: 15px; gap: 4px;">
                </li>
                <li class="nav-item">
                    <a class="nav-link"
                        style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word;"
                        href="{{ url('/') }}">@lang('Home')</a>
                </li>
            </ul>
        </div>

        </div>

    </ul>

    <div class="container">
        {{-- @forelse ( as ) --}}
        @forelse ($books as $book)
            <div class="container d-flex justify-content-between align-items-center mb-3"
                style="max-width: 1041px; height:auto;margin-top: 13px; background: white; border-radius: 4px; border: 1px solid white">
                <div class="col-md-8" style="margin-bottom: 32px;">
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p
                                style="margin-bottom: 24px;text-align: right; color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 700; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word">
                                {{ $book->author->name }}
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p
                                style="margin-bottom: 24px;width: 100%; text-align: right; color: #1B3764; font-size: 22px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">
                                {{ $book->title }}
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p class="font-weight-bold"
                                style="margin-bottom: 24px;text-align: right; color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 400; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word">
                                {{ $book->category->category_name }}
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5" style="text-align: right;">
                            <p class="text-muted" style="margin-bottom: 24px; text-align: left;">
                                @if (app()->getLocale() == 'ar')
                                    {{ \Carbon\Carbon::parse($book->created_at)->locale('ar')->isoFormat('DD  MMMM  YYYY') }}
                                @else
                                    {{ date('F d Y', strtotime($book->created_at)) }}
                                @endif
                            </p>
                        </div>
                        <div class="col-sm-5">
                            <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">
                                @lang('created At')
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p class="text-muted" style="margin-bottom: 24px;text-align: left;"> {{ $book->cart->count }}(
                                @lang('Book')
                                )</p>
                        </div>
                        <div class="col-sm-5" style="justify-content: flex-end;">
                            <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">
                                @lang('Count')
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p class="text-muted" style="margin-bottom: 24px;text-align: left;">
                                {{ $book->cart->count * $book->price }}(
                                @lang('$')
                                )</p>
                        </div>
                        <div class="col-sm-5" style="justify-content: flex-end;">
                            <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">
                                @lang('Price')
                            </p>
                        </div>
                    </div>
                    <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p class="text-muted" style="margin-bottom: 24px;text-align: left;"> {{ $book->imageSize }}(
                                @lang('MB')
                                )</p>
                        </div>
                        <div class="col-sm-5" style="justify-content: flex-end;">
                            <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">
                                @lang('File size')
                            </p>
                        </div>
                    </div>
                    {{-- <div class="row" style="justify-content: flex-end;">
                        <div class="col-sm-5">
                            <p class="text-muted" style="margin-bottom: 24px;text-align: left;">{{ $book->extension }}</p>
                        </div>
                        <div class="col-sm-5">
                            <p class="font-weight-bold" style=" text-align: right;">
                                @lang('File type')
                            </p>
                        </div>
                        <div class="col-sm-5">
                            <p class="text-muted" style="margin-bottom: 24px;text-align: left;">{{ $book->downloaded_count }}</p>
                        </div>
                        <div class="col-sm-5">
                            <p class="font-weight-bold" style=" text-align: right;">
                                @lang('Download')
                            </p>
                        </div>
                    </div> --}}
                    <div class="row" style="margin-bottom: 24px;justify-content: flex-end;">
                        <p style="color: #EBBB3F;font-size: 16px;font-family: Almarai;font-weight: 400;text-align: left;">
                            @lang('Rating')({{ $book->rating }})
                        </p>
                        <p
                            style="margin-right: 15px;color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 400;text-align: left;">
                            @lang('Reviews') ({{ $book->commentCount }})
                        </p>
                        <div class="row" style="margin-right: 10px;">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $book->rating)
                                    <img src="{{ asset('images/Star (1).png') }}" alt=""
                                        style="margin-right: 4px;">
                                @else
                                    <img src="{{ asset('images/Star (4).png') }}" alt=""
                                        style="margin-right: 4px;">
                                @endif
                            @endfor
                        </div>
                    </div>
                    <div class="row" style="gap:20px;justify-content: flex-end;margin-bottom: 24px;">








                        <button class="btn btn-primary"
                            style="color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word; width: 128px; height: 44px; padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex ;background-color:white;">
                            <div
                                style="text-align: right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word">
                                <a href="{{ route('cart.delete', $book->cart->id) }}">
                                    @lang('delete')
                                </a>
                            </div>
                            <div style="width: 20px; height: 20px; position: relative">
                                <img src="{{ asset('images/icons8-delete-24.png') }}"
                                    style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">
                            </div>
                        </button>
                    </div>
                </div>

                <div class="col-md-4" style="margin-bottom: 32px;">
                    <img src="{{ asset('storage/' . $book->images->where('type', 'books')->first()->src) }}"
                        class="card-img-top rounded-top" alt="Book Cover"
                        style="height: 431.91992px;max-width:364px;border-radius: 8px;margin: 10px;">
                </div>
            </div>
        @empty
            <div class="container d-flex flex-wrap sultan justify-content-center"
                style="margin: auto; max-width: 1191px; gap: 37px;border-radius: 4px; border: 1px #F6F8FC  solid">
                <div class="container text-center">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6">
                            <div class="d-flex flex-column align-items-center">
                                <img src="{{ asset('images/Rename.gif') }}" alt="Empty Page Image"
                                    class="img-fluid rounded mt-4">
                                <p class="text-muted mt-3"
                                    style="font-size: 22px; font-family: Almarai; font-weight: 400;">
                                    @lang('There is no data')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- <x-modalBody :route="route('book.review.store', $book->id)" /> --}}

    {{-- Additional sections like book descriptions, related books, related authors can be added here --}}

@endsection

@extends('layouts.app')
@section('content')

@if(session('success'))
<div class="container"
            style="max-width:1041px;height: 50px; margin-top: 10px;">
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="container"
            style="max-width:1041px;height: 50px; margin-top: 10px;">
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
</div>
@endif
{{-- </div> --}}

    <ul>
        <div class="container"
            style="max-width:1041px;height: 50px;background:white; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08); margin-top: 10px; display: flex; justify-content: flex-end;">
            <li class="nav-item"style="">
                <a class="nav-link"
                    href="{{ route('books') }}"style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">{{ $book->title }}</a>
            </li>
            <li class="nav-item">
                <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                    style="margin-top: 15px;justify-content: flex-start;align-items: flex-start;gap: 4px;display: flex">
            </li>

            <li class="nav-item"style=" ">
                <a class="nav-link"
                    href="{{ route('bestBooks') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    @lang('Book')</a>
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
    <div class="container d-flex justify-content-between align-items-center mb-3"
        style="max-width: 1041px; height:auto;margin-top: 13px; background: white; border-radius: 4px; border: 1px solid white">
        <div class="col-md-8" style="margin-bottom: 32px;">
            <div class="row" style="justify-content: flex-end;">
                <div class="col-sm-5">
                    <p
                        style="margin-bottom: 24px;text-align: right; color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 700; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word">
                        {{ $book->author->name }} </p>
                </div>
            </div>
            <div class="row" style="justify-content: flex-end;">
                <div class="col-sm-5">
                    <p
                        style="margin-bottom: 24px;width: 100%; text-align: right; color: #1B3764; font-size: 22px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word">
                        {{ $book->title }}</p>
                </div>
            </div>
            <div class="row" style="justify-content: flex-end;">
                <div class="col-sm-5">
                    <p class="font-weight-bold"
                        style="margin-bottom: 24px;text-align: right; color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 400; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word">
                        {{ $book->category->category_name }} </p>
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
                    <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">@lang('created At')
                    </p>
                </div>
            </div>
            <div class="row"style="justify-content: flex-end;">
                <div class="col-sm-5">
                    <p class="text-muted" style="margin-bottom: 24px;text-align: left;"> {{ $size }}(
                        @lang('MB')
                        )</p>
                </div>
                <div class="col-sm-5"style="justify-content: flex-end;">

                    <p class="font-weight-bold" style="margin-bottom: 24px; text-align: right;">@lang('File size')
                    </p>
                </div>

            </div>
            <div class="row"style="margin-bottom: 24px;justify-content: flex-end;">
                <div class="col-sm-5">
                    <p class="text-muted" style="margin-bottom: 24px;text-align: left;">{{  $extension }}</p>
                </div>
                <div class="col-sm-5">
                    <p class="font-weight-bold" style=" text-align: right;">@lang('file type')</p>
                </div>
                <div class="col-sm-5">
                    <p class="text-muted" style="margin-bottom: 24px;text-align: left;">{{ $book->downloaded_count }}</p>
                </div>
                <div class="col-sm-5">
                    <p class="font-weight-bold" style=" text-align: right;">@lang('download')</p>
                </div>
                

            </div>
            <div class="row " style="gap:20px;justify-content: flex-end;margin-bottom: 24px;">
                <p style="color: #EBBB3F;font-size: 16px;font-family: Almarai;font-weight: 400;text-align: left;">
                    @lang('rating')({{ $rating }})</p>

                <p
                    style="margin-right: 15px;color: #EBBB3F; font-size: 16px; font-family: Almarai; font-weight: 400;text-align: left;">
                    @lang('Reviews') ({{ $commentCount }})</p>
                <div class="row" style="margin-right: 10px;">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $rating)
                            <img src="{{ asset('images/Star (1).png') }}" alt="" style="margin-right: 4px;">
                        @else
                            <img src="{{ asset('images/Star (4).png') }}" alt="" style="margin-right: 4px;">
                        @endif
                    @endfor
                </div>


            </div>
            <div class="row" style="margin-bottom: -40px;gap: 10px;justify-content: flex-end;">

                <button class="btn btn-primary"
                    style="margin-left:18px;color: #1B3764;font-size: 12px;font-family: Almarai;font-weight: 700;line-height: 24px;word-wrap: break-word;width: 110px;height: 44px;padding-left: 8px;padding-right: 8px;padding-top: 4px;padding-bottom: 4px;border-radius: 4px;border: 1px #1B3764 solid;justify-content: center;align-items: center;gap: 8px;display: inline-flex;background-color:white;">
                    <div
                        style="text-align: right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word">
                        <a href="{{ asset('storage/' . $book->images->where('type', 'pdf')->first()->src) }}">
                            @lang('Book')
                        </a>
                    </div>
                    <div style="width: 20px; height: 20px; position: relative">
                        <img src="{{ asset('images/book-open-cover 1.png') }}"
                            style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">

                    </div>
                </button>


                <button class="btn btn-primary"
                    style="color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word; width: 128px; height: 44px; padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex ;background-color:white;">
                    <div
                        style="text-align: right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word">
                        <a href="{{ route('books.download', $book->id) }}">@lang('Download book')</a>
                    </div>

                    <div style="width: 20px; height: 20px; position: relative">
                        <img src="{{ asset('images/download.png') }}"
                            style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">

                    </div>
                </button>

                <button type="button" class="btn btn-primary"
                    style="color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word; width: 88px; height: 44px; padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex ;background-color:white;"
                    data-toggle="modal" data-target="#exampleModalCenter">
                    <div
                        style="text-align: right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word">
                        @lang('rating')
                    </div>
                    <div style="width: 20px; height: 20px; position: relative">
                        <img src="{{ asset('images/Star (2).png') }}"
                            style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">
                    </div>
                </button>
                @if (Auth()->user())
                    <button
                        style="margin-right: 15px;color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word; width: 88px; height: 44px; padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex; background-color: white;"
                        id="saveButton1" type="button" class="submit1" data-book-id1="{{ $book->id }}"
                        data-book-route="{{ route('book.saved', $book) }}">
                        @lang('save')
                        <div style="width: 20px; height: 20px; position: relative">
                            <img id="saveImage1" src="{{ asset('images/save.png') }}" class="mr-2"
                                style="width: 18.33px; height: 20px; left: 12px; position: absolute" />
                            @if (auth()->user())
                                @if (auth()->user()->booksWhoSaved->contains($book))
                                    <img id="saveImage1" src="{{ asset('images/bookmark.png') }}" class="mr-2"
                                        style="width: 18.33px; height: 20px; left: 12px; position: absolute" />
                                @endif
                            @endif

                            <div style="width: 20px; height: 20px; position: relative">
                    </button>

                @endif
                <button class="btn btn-primary"
                style="color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word; width: 128px; height: 44px; padding-left: 8px; padding-right: 8px; padding-top: 4px; padding-bottom: 4px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex ;background-color:white;">
                <div
                    style="text-align: right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 24px; word-wrap: break-word">
                    <a href="{{ route('books.cart', $book->id) }}">@lang('Add to Cart')</a>
                </div>

                <div style="width: 20px; height: 20px; position: relative">
                    <img src="{{ asset('images/icons8-cart-26.png') }}"
                        style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">

                </div>
            </button>
            </div>
        </div>

        <div class="col-md-4"style="margin-bottom: 32px;">
            <img src="{{ asset('storage/' . $book->images->where('type', 'books')->first()->src) }}"
                class="card-img-top rounded-top" alt="Book Cover"
                style="height: 431.91992px;max-width:364px;border-radius: 8px;margin: 10px;">
        </div>

    </div>
    </div>
    <x-modalBady :route="route('book.review.store', $book->id)" />


    {{-- bookDescrptions  --}}
    <div
        class="container"style=" margin-top: 12px; max-width:1041px;  background: white; border-radius: 4px;   #ccc solid">
        <div class="row"style="max-width: 1041px;">
            <div class="col "style="max-width: 1041px;">
                <div class="card" style=" border-radius: 4px;border:white solid">
                    <h2 class="text-right"
                        style="margin-top: 24px;margin-right: 24px;text-align: right;color: #1B3764;font-size: 22px;font-family: Almarai;font-weight: 700;word-wrap: break-word;">
                        @lang('A brief overview of the book')
                    </h2>

                    <div class="card-body text-right">
                        <p class="m-0 text-muted"
                            style="text-align: right; color: #646E79; font-size: 16px; font-family: Almarai; font-weight: 400; line-height: 32px; letter-spacing: 0.08px; word-wrap: break-word;">
                            {{ $book->description }}
                            <a href="#" class="text-warning font-weight-bold"></a>
                        </p>

                        <div class="row text-right">
                            <div class="row-md-6 text-right">
                                <p
                                    style="color: #EA4646; font-size: 16px; font-family: Almarai; font-weight: 700; line-height: 32px; word-wrap: break-word;">
                                    @lang('Share the book with friends')
                                </p>
                            </div>

                        </div>
                        <div class="row gap-8 text-right " style="margin-top:24px;">
                            <img src="{{ asset('images/vimeo-black.png') }}" style="width: 24px; height: 21px;">
                            <img src="{{ asset('images/twitter-black.png') }}" style="width: 24px; height: 20px;">
                            <img src="{{ asset('images/facebook-black.png') }}" style="width: 24px; height: 24px;">
                            <img src="{{ asset('images/whatsapp.png') }}" style="width: 22px; height: 22px;">
                            <div class="bg-light"
                                style="width: 13.03px; height: 12.13px; position: absolute; left: 4.61px; top: 5.03px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ratings --}}

    <div class="container">
        <div class="card mb-3" style="max-width: 1041px; margin: 12px auto; border-radius: 4px;border:white">
            <h2 class="card text-right"
                style="margin-bottom:24px; margin-right:24px;margin-top:24px;color: #1B3764; font-size: 22px; font-family: Almarai; font-weight: 700;border:white;">
                @lang('Ratings')
            </h2>
            @foreach ($book->ratings as $key => $rating)
                @if ($rating->comment && $rating->status == 'approved')
                    @if ($rating->status == 'approved')
                        <div class="card-body mb-4">
                            <div class="d-flex align-items-center justify-content-end"style="gap: 5px;">

                                <p class="mb-0 font-weight-bold"
                                    style=" color: #1B3764;font-size: 18px; font-family: Almarai;">
                                    {{ $rating->user->name }}
                                </p>

                                @if (auth()->user())
                                    <img src="{{ auth()->user()->avatarUrl }}" class="rounded-circle" alt="User Image"
                                        style="width: 96px; height: 96px; border-radius: 8px;">
                                @else
                                    <img src="{{ asset('images/default_avatar.png') }}" class="rounded-circle"
                                        alt="User Image" style="width: 96px; height: 96px; border-radius: 8px;">
                                @endif
                            </div>
                            <div class="d-flex align-items-center justify-content-end"style="margin-right: 100px;">
                                <p class="m-0 text-muted text-right"
                                    style="font-size: 16px; font-family: Almarai; color: #646E79;">
                                    {{ $rating->comment }}
                                </p>
                            </div>

                            <div class="d-flex justify-content-end mt-2"style="margin-right: 100px;">
                                <div class="mr-auto">
                                    <p class="mb-0 font-weight-bold"
                                        style="color: #646E79;font-size: 14px; font-family: Almarai;">
                                        {{ $book->created_at->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <p style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 400;">
                                        @lang('Ratings')({{ $rating->rating }})
                                    </p>
                                    @for ($i = 1; $i <= $rating->rating; $i++)
                                        <img src="{{ asset('images/Star (1).png') }}" alt="Star"
                                            style="width: 20px; height: 20px;">
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @if ($key < count($book->ratings) - 1)
                            <hr class="mb-4">
                        @endif
                    @endif
                @endif
            @endforeach
        </div>
    </div>


    <br><br>



    {{-- related bookes --}}

    <div
        class="container d-flex flex-wrap sultan justify-content-center"style="margin: auto; max-width: 1041px; gap: 37px; background: white; border-radius: 4px; border: 1px white solid;margin-bottom:12px">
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
            <div class="container justify-content-between align-items-center"
                style="max-width:1041px;margin-top: 20px;margin-bottom:20px;">
                <div class="row  justify-content-between align-items-center">
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 22px; font-weight: 400; word-wrap: break-word">
                            @lang('View all')
                        </h2>
                    </div>
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 24px; font-weight: 700; word-wrap: break-word">
                            @lang('Related books') </h2>
                        </h2>
                    </div>
                </div>
            </div>

            <x-card :books="$books" />
        @endif
    </div>






    {{-- related booke author --}}
    <div
        class="container d-flex flex-wrap sultan justify-content-center"style="margin: auto; max-width: 1041px; gap: 37px; background: white; border-radius: 4px; border: 1px white solid;margin-bottom:12px">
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
            <div class="container justify-content-between align-items-center"
                style="max-width:1041px;margin-top: 20px;margin-bottom:20px;">
                <div class="row  justify-content-between align-items-center">
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 22px; font-weight: 400; word-wrap: break-word">
                            @lang('View all')
                        </h2>
                    </div>
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 24px; font-weight: 700; word-wrap: break-word">
                            @lang('Other books by') {{ $book->author->name }}
                        </h2>
                    </div>
                </div>
            </div>

            <x-card :books="$bookAuthor" />
        @endif
    </div>
    </div>
@endsection

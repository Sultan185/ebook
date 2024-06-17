@extends('layouts.app')
@section('content')
    <ul>
        <div class="container"
            style="margin-bottom: 12px;max-width:1041px;height: 50px;background:white;box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08);margin-top: 10px;display: flex;justify-content: flex-end;">
            <li class="nav-item"style="">
                <a class="nav-link"
                    href="#"style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">{{ $author->name }}</a>
            </li>
            <li class="nav-item">
                <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                    style="margin-top: 15px;justify-content: flex-start;align-items: flex-start;gap: 4px;display: flex">
            </li>

            <li class="nav-item"style=" ">
                <a class="nav-link"
                    href="{{ route('authors') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    @lang('Authors')</a>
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
    <div class="container d-flex justify-content-end "
        style="margin-bottom:24px;max-width:1041px; background: white; border-radius: 4px;  #ccc solid">
        <div class="row ">

            <div class="col-md-7" style="margin-top: 60px">
                <div class="d-flex flex-wrap align-items-center">
                    <div class="p-3 d-flex flex-column justify-content-start align-items-end gap-4">
                        <div class="text-right">
                            <h1 class="font-weight-bold"
                                style="color: #1B3764;font-size: 18px; font-family: Almarai; font-weight: 400; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word;">
                                {{ $author->name }}</h1>
                        </div>
                        <div class="text-right">
                            <p class="text-secondary">{{ $author->description }}</p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="text-warning">
                                {{-- @dd($author->ratings) --}}
                                @lang('Reviews') ({{ $author->ratings->where('status','approved')->count() }})
                            </div>
                            @for ($i = 1; $i <= 5; $i++)
                                @if (
                                    $i <=
                                        \App\Models\Rating::where(['rateable_id' => $author->id, 'status' => 'approved'])->pluck('rating')->avg())
                                    <img src="{{ asset('images/Star (1).png') }}" alt="" class="star-icon">
                                @else
                                    <img src="{{ asset('images/Star (4).png') }}" alt="" class="star-icon">
                                @endif
                            @endfor
                        </div>
                        <div class="d-flex gap-3">
                            @if (auth()->user())
                                <button type="button" class="btn "
                                    style="width: 100%; height: 100%; padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 4px; border: 1px #1B3764 solid; justify-content: center; align-items: center; gap: 8px; display: inline-flex"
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
                            @endif
                            {{-- modal --}}
                            <x-modalBady :route="route('author.review.store', $author->id)" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">

                <img class="rounded-circle" style="margin-bottom: 40px;margin-top: 40px;width: 208px;height: 208px;"
                    src="{{ asset('storage/' . $author->image->first()->src) }}" />
            </div>
        </div>
    </div>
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
                style="max-width:1041px;margin-top:24px;margin-bottom:20px;">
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
                            @lang('Other books by') {{ $author->name }}
                        </h2>
                    </div>
                </div>
            </div>

            <x-card :books="$bookAuthor" />
        @endif
    </div>
    </div>
@endsection

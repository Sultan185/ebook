@extends('layouts.app')
@section('content')
    <div class="container my-12 " style="padding: 35px;margin-bottom: -26px;">
        <div class="row justify-content-center"style="margin-bottom: 12px;">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h1 class="text-center">{{ $book->title }}</h1>

                    </div>
                    <div class="card-body">
                        <h4 class="text-center text-red ">{{ $book->description }}</h4>
                        <br>

                        {{-- <a style="text-decoration: none"
                            href="{{ asset('storage/' . $book->images->where('type', 'pdf')->first()->src) }}" download> --}}
                        {{-- <a href="{{ route('downloadBook', $book->id) }}" class="btn btn-primary">Download</a> --}}

                        <button class="btn btn-primary"
                            style="margin-left: 378px;/* margin: auto; */color: #1B3764;font-size: 12px;font-family: Almarai;font-weight: 700;line-height: 24px;word-wrap: break-word;width: 138px;height: 44px;padding-left: 8px;padding-right: 8px;padding-top: 4px;padding-bottom: 4px;border-radius: 4px;border: 1px #1B3764 solid;justify-content: center;align-items: center;gap: 8px;display: inline-flex;background-color:white;">
                            <a href="{{ route('downloadBook', $book->id) }}
                                    style="text-align:
                                right; color: #1B3764; font-size: 12px; font-family: Almarai; font-weight: 700; line-height:
                                24px; word-wrap: break-word">

                                @lang('Download book')</a>
                            </a>

                            <div style="width: 20px; height: 20px; position: relative">
                                <img src="{{ asset('images/download.png') }}"
                                    style="width: 18.33px; height: 19.82px; left: 0.83px; top: -0px; position: absolute;">

                            </div>
                        </button>

                    </div>
                </div>
            </div>
        </div>
        {{-- related bookes --}}
        <div
            class="container d-flex flex-wrap sultan justify-content-center"style=" margin: auto; max-width: 1041px; gap: 37px; background: white; border-radius: 4px; border: 1px   #ccc solid;margin-bottom:12px">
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
    </div>
    <div style="position: absolute;
        margin-top: 12%;

    top: 40px; left: 40px;">
        <x-smart-ad-component slug="Drugs" />
    </div>
@endsection

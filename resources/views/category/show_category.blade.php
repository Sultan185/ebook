@extends('layouts.app')
@section('content')

    <ul>
        <div class="container"
            style="max-width:1041px;height: 50px;background:white; box-shadow: 0px 4px 12px rgba(30, 92, 186, 0.08); margin-top: 10px; display: flex; justify-content: flex-end;">
            <li class="nav-item"style="">
                <a class="nav-link"
                    href="#"style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word"></a>
            </li>
            <li class="nav-item">
                <img src="http://127.0.0.1:8000/images/topcoat_next-light.png" alt=""
                    style="margin-top: 15px;justify-content: flex-start;align-items: flex-start;gap: 4px;display: flex">
            </li>

            <li class="nav-item"style=" ">
                <a class="nav-link"
                    href="{{ route('category') }}"style="color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 800; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                    @lang('Categories')</a>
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

    <div class="container" style="padding: inherit;/* margin: auto; */max-width: 1130px;position: relative;">
        <div class="row" style="margin:auto; gap: 10px;">
            @if ($categories->isEmpty())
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
                <div class="container">
                    <div class="m-5 row">
                        @foreach ($categories as $category)
                            <div class="col-md-3 col-sm-4 mb-4">
                                <div class="card category-card">
                                    <div class="card-body text-center">
                                        @if ($category->images->first())
                                            <a href="{{ route('categoryBooks', $category->id) }}">
                                                <img src="{{ asset('storage/' . $category->images->first()->src) }}"
                                                    alt="Category Image" class="img-fluid rounded-circle mb-3"
                                                    style="width: 96px; height: 96px; margin:auto">
                                            </a>
                                        @else
                                            <div class="rounded-circle"
                                                style="width: 96px; height: 96px; background: #D9D9D9; margin:auto;"></div>
                                        @endif
                                        <h5 class="card-title">
                                            <a href="{{ route('categoryBooks', $category->id) }}"
                                                style="text-decoration: none;">{{ $category->category_name }}</a>
                                        </h5>

                                        <div class="d-flex flex-column align-items-center mt-2">
                                            <div class="mb-2" style="color: #5C6A79; font-size: 14px;">
                                                ({{ $category->books->where('status','approved')->count() }})
                                                @lang('Book')
                                            </div>
                                            <div class="d-flex align-items-center mt-2">
                                                <div class="ml-2" style="color: #EBBB3F; font-size: 14px;">
                                                    {{ $category->books->where('status','approved')->count() }}
                                                    @lang('Book')
                                                </div>
                                                <div class="m-lg-1 " style="width: 16px; height: 16px;"> <img
                                                        src="{{ asset('images/book-open.png') }}"
                                                        style="margin-left: 5px; width: 16px; height: 16px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
<style>
    .category-card:hover {
        box-shadow: 0 0 10px rgba(19, 79, 164, 0.443);
        /* Red box shadow on hover */
        transform: scale(1.05);
        transition: box-shadow 0.3s ease, transform 0.3s ease;
        /* Adding a smooth transition effect */
    }
</style>

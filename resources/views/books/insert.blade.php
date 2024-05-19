@extends('layouts.app')
@section('content')
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-info" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('books.store') }}" method="post" enctype="multipart/form-data">
            <form id="myForm"action="{{ route('books.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row" style="margin-top:7%; ">
                    <div class="col-md-9" style="margin: auto">
                        <div class="bg-white p-4 rounded border shadow-lg" style="max-width: 1600px;">
                            <div class="d-flex flex-column justify-content-center align-items-center gap-4">
                                <div class="d-flex align-items-stretch text-center text-primary">
                                    <h4 class="font-weight-bold"
                                        style="color: #1B3764; font-size: 22px; font-family: Almarai; font-weight: 800;">
                                        @lang('Publish your books on my book library')
                                    </h4>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bookTitle"
                                                style="color: #646E79;  font-family: Almarai; font-weight: 400; text-transform: capitalize;margin-left:76%">@lang('Book title*')en</label>
                                            <input type="text" class="form-control mt-2" id="bookTitle" name="title"
                                                placeholder="@lang('Book title*')"
                                                style="height:100%; padding: 16px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid; justify-content: flex-end; align-items: center; gap: 8px; display: inline-flex; direction: rtl;">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bookTitle"
                                                style="color: #646E79;  font-family: Almarai; font-weight: 400; text-transform: capitalize;margin-left:78%">@lang('Book title*')ar</label>
                                            <input type="text" class="form-control mt-2" id="bookTitle" name="title_ar"
                                                placeholder="@lang('Book title*')"
                                                style="width: 100%; height: 100%; padding: 16px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid; justify-content: flex-end; align-items: center; gap: 8px; display: inline-flex; direction: rtl;">
                                            @error('title_ar')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div style="display: flex; align-items: center;"class="justify-content-between">
                                                <button type="button" style="background:#1B3764 ;margin-left:3%;"
                                                    class=" block dark:bg-blue-600 dark:focus:ring-blue-800 dark:hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium hover:bg-blue-800 px-5 py-2 rounded-lg text-center text-sm text-white"
                                                    data-toggle="modal" data-target="#exampleModalCenter">
                                                    @lang('Add Author')
                                                </button>

                                                <label for="authorName"
                                                    style="padding-left: 18%;color: #646E79; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; width: 30%; margin-left: 8%;">
                                                    @lang('Author name*')
                                                </label>
                                            </div>
                                            <select class="form-control mt-2 "
                                                style="width: 100%; height: 100%; padding: 16px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid; justify-content: flex-end; align-items: center; gap: 8px; display: inline-flex; direction: rtl;"
                                                id="author_id" name="author_id" required>
                                                <option value=" @lang('Author name*')">
                                                    @lang('Author name*')
                                                </option>
                                                @foreach ($authors as $author)
                                                    @if ($author->status == 'approved')
                                                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('author_id')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div><br>
                                <div class="form-group" style="margin-top:-31px">
                                    <label for="bookCategory"
                                        style="color: #646E79; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize; display: inline-block; width: 30%;margin-left: 88%;">@lang('Book section *')</label>
                                    <div class="input-group">
                                        <select class="form-control" id="bookDescription" name="category_id"
                                            style="width: 96%; height: 100%; padding: 16px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid; justify-content: flex-end; align-items: center; gap: 8px; display: inline-flex; direction: rtl;">
                                            <option value="">@lang('Book section *') </option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="bookCover"
                                    style="padding-left: 4%;color: #646E79; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize;margin-left:80%">@lang('Description Book')</label>
                                <div>
                                    <textarea class="form-control" id="bookDescription" rows="4" placeholder="@lang('Description Book')" name="description"
                                        style="margin-left:2%;width: 96%; height: 100%; padding: 16px; background: #F6F8FC; border-radius: 32px; border: 1px #DCE1E9 solid; justify-content: flex-end; align-items: center; gap: 8px; display: inline-flex; direction: rtl;"></textarea>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="bookCover"
                                            style="color: #646E79; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize;margin-left:78%">@lang('Book Cover*')</label>
                                        <div class="input-group">
                                            <label class="input-group-text" for="inputGroupFile01"
                                                style="margin-left: 90%;">
                                                <svg width="25px" height="25px" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">

                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke="#CCCCCC" stroke-width="4.8">
                                                        <path
                                                            d="M13.5 3H12H8C6.34315 3 5 4.34315 5 6V18C5 19.6569 6.34315 21 8 21H12M13.5 3L19 8.625M13.5 3V7.625C13.5 8.17728 13.9477 8.625 14.5 8.625H19M19 8.625V11.8125"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M17.5 21L17.5 15M17.5 15L20 17.5M17.5 15L15 17.5"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M13.5 3H12H8C6.34315 3 5 4.34315 5 6V18C5 19.6569 6.34315 21 8 21H12M13.5 3L19 8.625M13.5 3V7.625C13.5 8.17728 13.9477 8.625 14.5 8.625H19M19 8.625V11.8125"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M17.5 21L17.5 15M17.5 15L20 17.5M17.5 15L15 17.5"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                        </path>
                                                    </g>
                                                </svg>
                                            </label>
                                            <input type="file" class="form-control"
                                                onchange="displayImageFileName(this)" accept="image/*"
                                                id="inputGroupFile01" style="display:none" name="image">
                                            <div id="selectedImageFileName"></div>
                                            <!-- This div will display the selected image file name -->
                                            @error('image')
                                                <p class="text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group"style="    margin-right: 4%;">
                                        <label for="bookCover"
                                            style="color: #646E79; font-size: 18px; font-family: Almarai; font-weight: 400; text-transform: capitalize;margin-left:78%">@lang('Upload Book')</label>
                                        <div class="input-group">
                                            <label class="input-group-text" for="inputGroupFile02"
                                                style="margin-left: 90%;">
                                                <svg width="25px" height="25px" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke="#CCCCCC" stroke-width="4.8">
                                                        <path
                                                            d="M13.5 3H12H8C6.34315 3 5 4.34315 5 6V18C5 19.6569 6.34315 21 8 21H12M13.5 3L19 8.625M13.5 3V7.625C13.5 8.17728 13.9477 8.625 14.5 8.625H19M19 8.625V11.8125"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M17.5 21L17.5 15M17.5 15L20 17.5M17.5 15L15 17.5"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path
                                                            d="M13.5 3H12H8C6.34315 3 5 4.34315 5 6V18C5 19.6569 6.34315 21 8 21H12M13.5 3L19 8.625M13.5 3V7.625C13.5 8.17728 13.9477 8.625 14.5 8.625H19M19 8.625V11.8125"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M17.5 21L17.5 15M17.5 15L20 17.5M17.5 15L15 17.5"
                                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </g>
                                                </svg>
                                            </label>
                                            <input type="file" class="form-control" onchange="displayFileName(this)"
                                                accept=".pdf,.doc,.docx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                                id="inputGroupFile02" name="pdf" style="display:none">
                                            <div id="selectedFileName"></div>
                                            <!-- This div will display the selected file name -->
                                            @error('pdf')
                                                <p class="text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="p-2">
                                    <h2 class="text-primary font-weight-bold m-2 "
                                        style="color: #1B3764; font-size: 20px; font-family: Almarai; font-weight: 700; line-height: 21px; word-wrap: break-word; text-align: right;">
                                        @lang('Terms of Service :')</h2>
                                    <ul class="list-unstyled">
                                        <li
                                            style="color: #646E79; font-size: 16px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 21px; word-wrap: break-word; text-align: right;">
                                            @lang('The work must be of private production and not copied.')</li>
                                        <li
                                            style="color: #646E79; font-size: 16px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 21px; word-wrap: break-word; text-align: right;">
                                            @lang('The work must be free from the use of any offensive words or images.')</li>
                                        <li
                                            style="color: #646E79; font-size: 16px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 21px; word-wrap: break-word; text-align: right;">
                                            @lang('It does not include anything that incites hatred against any sect of society.')</li>
                                        <li
                                            style="color: #646E79; font-size: 16px; font-family: Almarai; font-weight: 400; text-transform: capitalize; line-height: 21px; word-wrap: break-word; text-align: right;">
                                            @lang('The work must be free of spelling errors as much as possible.')</li>
                                    </ul>
                                </div>
                                <div
                                    style="width: 100%; height: 100%; padding-left: 24px; padding-right: 24px; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: center; gap: 16px; display: inline-flex">
                                    <button type="submit" class="btn btn-primary btn-lg"
                                        style="padding-bottom:1%;padding-top: 1%;padding-left:35%;padding-right: 38%; color: white; font-size: 20px; font-family: Almarai; font-weight: 700; text-transform: uppercase; word-wrap: break-word; background: #1B3764; border-radius: 32px;">@lang('Publish Book')</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            {{-- modal --}}
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">@lang('Add Author')</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form class="space-y-6" action="{{ route('store.author') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <label for="authorName" class="block mb-2 text-sm font-medium text-gray-900"
                                        style="color: #646E79;">@lang('Name')*En</label>
                                    <input type="text" id="authorName" name="name" required
                                        style="background: #F6F8FC;"
                                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-dark">
                                    <label for="authorName_ar" class="block mb-2 text-sm font-medium text-gray-900"
                                        style="color: #646E79;">@lang('Name')*Ar</label>
                                    <input type="text" id="authorName_ar" name="name_ar" required
                                        style="background: #F6F8FC;"
                                        class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-dark">

                                    @error('name')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="authorDescription" class="block mb-2 text-sm font-medium text-gray-900"
                                        style="color: #646E79;">@lang('Description')*En</label>
                                    <input id="authorDescription" name="description" required
                                        style="background: #F6F8FC;"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-dark">
                                    <label for="authorDescription" class="block mb-2 text-sm font-medium text-gray-900"
                                        style="color: #646E79;">@lang('Description')*Ar</label>
                                    <input id="authorDescription" name="description_ar" required
                                        style="background: #F6F8FC;"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-dark">

                                    @error('description')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="author_image"
                                        class="form-label px-2 py-1 bg-gray-200 text-gray-900 rounded-lg cursor-pointer hover:bg-gray-300">
                                        @lang('Author Image') must be (peg,png,jpg,gif)
                                    </label>
                                    <input type="file" id="author_image" name="image" accept="image/*"
                                        onchange="displayFileName(this)" required
                                        class="hidden bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-dark">
                                    @error('image')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" style="background:#1B3764"
                                    class="w-full text-white hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">@lang('Add Author')</button>
                            </form>
                            {{-- <form action="{{ route('authors.admin.store') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Author Name (English)</label>
                                    <input type="text" name="name" id="name" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label for="name_ar">Author Name (Arabic)</label>
                                    <input type="text" name="name_ar" id="name_ar" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Author Description (English)</label>
                                    <textarea name="description" id="description" class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="description_ar">Author Description (Arabic)</label>
                                    <textarea name="description_ar" id="description_ar" class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="image">Author Image</label>
                                    <input type="file" name="image" id="image" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Create Author</button>
                            </form> --}}
                        </div>

                    </div>
                </div>
            </div>
        @endsection

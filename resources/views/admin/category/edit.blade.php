@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Edit Category
            </h1>
        </section>

        <section class="content">
            <div class="mt-3">
                <form method="post" action="{{ route('admin.category.update', $category->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="category_name_en" class="form-label">@lang('Category Name*')(English)</label>
                        <input type="text" class="form-control" name="category_name"
                            value="{{ $category->category_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="category_name_ar" class="form-label">@lang('Category Name*') (Arabic)</label>
                        <input type="text" class="form-control" name="category_name_ar"
                            value="{{ $category->getTranslation('category_name', 'ar') }}" required>
                    </div>

                    <div class="mb-3">
                        <br>
                        <label for="image" class="form-label">Category Image</label>
                        <br>
                        <img src="{{ asset('storage/' . $category->images->first()->src) }}" alt="User Image"
                        class="img-fluid rounded-circle mb-3"
                        style="width: 96px; height: 96px; margin:auto">
                        <br>
                        <input type="file" class="form-control" name="image" accept="image/*"
                            value="{{ $category->images->first() }}" >
                    </div>

                    <button type="submit" class="btn btn-primary">Add Category</button>
                </form>


        </section>
    </div>
@endsection

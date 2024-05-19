    @extends('layouts.admin')
    @section('content')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    Category
                    <small>Control panel</small>
                </h1>
            </section>

            <section class="content">
                <div class="mt-3">
                    <form method="post" action="{{ route('category.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="category_name_en" class="form-label">@lang('Category Name*')(English)</label>
                            <input type="text" class="form-control" name="category_name" required>
                            @error('category_name')
                            <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_name_ar" class="form-label">@lang('Category Name*') (Arabic)</label>
                            <input type="text" class="form-control" name="category_name_ar" required>
                            @error('category_name_ar')
                            <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Category Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*" required>
                            @error('image')
                            <span class="text-danger"> {{ $message }} </span>
                            @enderror

                        </div>

                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </form>


            </section>
        </div>
    @endsection

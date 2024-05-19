@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Author
                <small>Control panel</small>
            </h1>
        </section>

        <section class="content">
            <div class="mt-3">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <form action="{{ route('authors.admin.store') }}" method="post" enctype="multipart/form-data">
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
                </form>
            </div>

        </section>
    </div>
@endsection

@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Add New Book
            </h1>
        </section>

        <section class="content">
            @if (session('success'))
                <div class="alert alert-info" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <div class="row">
                <div class="col-md-12col-md-offset-3">
                    <div class="box box-primary">
                        <div class="box-body">
                            <form action="{{ route('admin.book.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="title_en">Title (English) *</label>
                                    <input type="text" class="form-control" id="title_en" name="title_en" required>
                                </div>
                                <div class="form-group">
                                    <label for="title_ar">Title (Arabic) *</label>
                                    <input type="text" class="form-control" id="title_ar" name="title_ar" required>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="author_id">Author *</label>
                                    <select class="form-control" id="author_id" name="author_id" required>
                                        <option value="">Select Author</option>



                                        @foreach ($authors as $author)
                                            @if ($author->status == 'approved')
                                                {
                                                <option value="{{ $author->id }}">{{ $author->name }}</option>

                                                }
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="category_id">Category *</label>
                                    <select class="form-control" id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                        
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="image">Image *</label>
                                    <input type="file" class="form-control" id="image" accept="image/*"
                                        name="image" required>
                                </div>
                                <div class="form-group">
                                    <label for="pdf">PDF *</label>
                                    <input type="file" class="form-control" id="pdf" accept=".pdf,.doc,.docx"
                                        name="pdf" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

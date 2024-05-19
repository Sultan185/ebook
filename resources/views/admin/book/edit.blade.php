@extends('layouts.admin')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Edit Book
            </h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-12col-md-offset-3">
                    <div class="box box-primary">
                        <div class="box-body">
                            <form action="{{ route('admin.book.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="form-group">
                                <label for="title_en">Title (English) *</label>
                                <input type="text" class="form-control" id="title_en" name="title_en" value="{{ old('title_en', $book->title) }}" required>
                            </div>
                            <div class="form-group">

                                    <label for="title_ar">Title (Arabic) *</label>
                                    <input type="text" class="form-control" id="title_ar" name="title_ar" value="{{ old('title_ar',$book->getTranslation('title', 'ar') )}}" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $book->description) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="author_id">Author *</label>
                                    <select class="form-control" id="author_id" name="author_id" required>
                                        @foreach ($authors as $author)
                                        @if ($author->status == 'approved')
                                            <option value="{{ $author->id }}" {{ ($author->id == $book->author_id) ? 'selected' : '' }}>{{ $author->name }}</option>
                                            
                                            @endif
                                            @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="category_id">Category *</label>
                                    <select class="form-control" id="category_id" name="category_id" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ ($category->id == $book->category_id) ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="image">Image *</label>
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-image"></i></span>
                                        </span>
                                        <input type="file" class="form-control" id="image" accept="image/*" name="image" >
                                    </div>
                                    @if  ($book->images->first()->src)
                                        <img src="{{ asset('storage/' . $book->images->first()->src) }}" alt="Book Image" width="100">
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="pdf">PDF *</label>
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-file-pdf"></i></span>
                                        </span>
                                        <input type="file" class="form-control" id="pdf" accept=".pdf,.doc,.docx" name="pdf">
                                    </div>
                                    @if ($book->images->where('type','pdf')->first()->src)
                                        <a href="{{ asset('storage/' . $book->images->where('type','pdf')->first()->src) }}" target="_blank">View PDF</a>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

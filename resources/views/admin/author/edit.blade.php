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
                <form method="post" action="{{ route('authors.admin.update',$author->id) }}" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="mb-3">
                        <label for="author_name_en" class="form-label ">Author Name</label>
                        <input type="text" class="form-control" name="name"  value="{{$author->name}}">
                    </div>

                    <div class="mb-3">
                        <label for="author_name_ar" class="form-label">Description</label>
                        <input type="text" class="form-control" name="description"  value="{{$author->description}}">
                    </div>

                    <div class="mb-3">
                        <br>
                        <label for="image" class="form-label">Author Image</label>
                        <br>
                        <img src="{{ asset('storage/' . $author->image->first()->src) }}" style="width:100px; height:75px"
                            alt="">
                        <input type="file" class="form-control" name="image" required>
                    </div>
                    <br>

                    <button type="submit" class="btn btn-primary">Add Author</button>
                </form>
            </div>

        </section>
    </div>

@endsection

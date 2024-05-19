@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Edit Page</h1>
        </section>
        <section class="content">
            <div class="mt-3">
                <form method="post" action="{{ route('admin.pages.update', $page->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="title">Page Title *</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $page->title }}" required>
                    </div>
                    <div class="form-group">
                        <label for="content">Page Content *</label>
                        <textarea id="editor" name="content">{{ $page->content }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Page</button>
                </form>
            </div>
        </section>
    </div>
@endsection

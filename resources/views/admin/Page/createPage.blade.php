@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Add Page</h1>
        </section>
        <section class="content">
            <div class="mt-3">
                <form method="post" action="{{ route('admin.pages.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="title">Page Title *</label>
                        <input type="text" class="form-control" id="title" name="title"  required>
                        @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    </div>
                    <div class="form-group">
                        <label for="content">Page Content *</label>
                        <textarea id="editor" name="content"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Page</button>
                </form>
            </div>
        </section>
    </div>
@endsection

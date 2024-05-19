@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Data Tables
                    <small>Author tables</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Data tables</li>
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                @if (session('success'))
                    <div class="alert alert-info" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header">
                                <h3 class="box-title">Data OF Author</h3>
                                <a href="{{ route('authors.admin.create') }}" class="btn btn-primary mt-3">Add Authors</a>

                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>image </th>
                                            <th>Author Name (en)</th>
                                            {{-- <th>Author Name (ar)</th> --}}
                                            <th>Description (en)</th>
                                            {{-- <th>Description (ar)</th> --}}
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($authors as $author)
                                            <tr>
                                                <td class="text-bold">
                                                    <img style="width:75px;height: 75px; object-fit: contain;"
                                                        src="{{ asset('storage/' . $author->image->first()->src) }}"
                                                        alt="Category Image">
                                                </td>
                                                <td class="text-bold">{{ $author->getTranslation('name', 'en') }}</td>
                                                {{-- <td class="text-bold">{{ $author->getTranslation('name', 'ar') }}</td> --}}
                                                <td class="text-bold">{{ $author->getTranslation('description', 'en') }}
                                                </td>
                                                {{-- <td class="text-bold">{{ $author->getTranslation('description', 'ar') }}</td> --}}

                                                <td class="text-bold">
                                                    <form action="{{ route('author.admin.updateStatus', $author->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-control"
                                                            onchange="updateStatus(this)">
                                                            <option value="pending"
                                                                {{ $author->status === 'pending' ? 'selected' : '' }}>
                                                                Pending
                                                            </option>
                                                            <option value="approved"
                                                                {{ $author->status === 'approved' ? 'selected' : '' }}>
                                                                Approved</option>
                                                            <option value="rejected"
                                                                {{ $author->status === 'rejected' ? 'selected' : '' }}>
                                                                Rejected</option>
                                                        </select>
                                                    </form>
                                                </td>
                                                <td class="text-bold">
                                                    <form action="{{ route('author.admin.destroy', $author->id) }}"
                                                        method="post" style="display: inline-block; margin-right: 10px;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            onclick="return confirm('Are you sure you want to delete this author?')"
                                                            style="border: none; background: none;">
                                                            <i class="ion-trash-a" style="color: red; font-size: 20px;"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ route('authors.admin.edit', $author->id) }}"
                                                        style="display: inline-block;">
                                                        <i class="fa fa-pencil-square-o"
                                                            style="color: rgb(196, 199, 15); font-size: 20px;"></i>
                                                    </a>
                                                </td>
                                        @endforeach

                                    </tbody>

                                </table>
                            </div><!-- /.box-body -->
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

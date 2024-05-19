@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Data Tables
                    <small>Books tables</small>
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
                                <h3 class="box-title">Data OF Books </h3>
                                <a href="{{ route('admin.book') }}" class="btn btn-primary mt-3">Add Books</a>

                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Authors</th>
                                            <th>Category</th>
                                            <th>Book Type</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                            <th>Published By</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($books as $book)
                                            <tr>
                                                <td class="text-bold" ><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343"><img style="width:75px;height: 75px; object-fit: contain;" src="{{asset('storage/'.$book->images->where('type','books')->first()->src)}}" width="75px" height="50px" alt=""></a></td>

                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ $book->title }}</a></td>
                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ $book->author->name }}</a></td>
                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ $book->category->category_name }}</a></td>
                                                <td  class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ pathinfo($book->images->where('type', 'pdf')->first()->src, PATHINFO_EXTENSION) }}</a></td>
                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ date("d/m/Y H:i", strtotime($book->created_at)) }}</a>
                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ date("d/m/Y H:i",strtotime($book->updated_at))}}</a></td>
                                                <td class="text-bold"><a href="{{route('admin.book.edit',$book->id)}}" style="color:#434343">{{ $book->failure_type }}</td>
                                                <td class="text-bold">

                                                    <form action="{{ route('book.admin.updateStatus', $book->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-control"
                                                            onchange="updateStatus(this)">
                                                            <option value="pending"
                                                                {{ $book->status === 'pending' ? 'selected' : '' }}>
                                                                Pending
                                                            </option>
                                                            <option value="approved"
                                                                {{ $book->status === 'approved' ? 'selected' : '' }}>
                                                                Approved</option>
                                                            <option value="rejected"
                                                                {{ $book->status === 'rejected' ? 'selected' : '' }}>
                                                                Rejected</option>
                                                        </select>
                                                    </form>
                                                </td>
                                                <td><form action="{{ route('admin.book.destroy', $book->id) }}"
                                                    method="post" style="display: inline-block; margin-right: 10px;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        onclick="return confirm('Are you sure you want to delete this author?')"
                                                        style="border: none; background: none;">
                                                        <i class="ion-trash-a" style="color: red; font-size: 20px;"></i>
                                                    </button>
                                                </form>
                                                <a href="{{route('admin.book.edit',$book->id)}}" style="display: inline-block;">
                                                    <i class="fa fa-pencil-square-o"
                                                        style="color: rgb(211, 225, 16); font-size: 20px;"></i>
                                                </a></td>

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

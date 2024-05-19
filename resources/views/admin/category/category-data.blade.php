@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Data Tables
                    <small>Category   tables</small>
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
                                <h3 class="box-title">Data OF Category</h3>
                                <a href="{{route('categories.create')}}" class="btn btn-primary mt-3" >Add Category</a>

                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <th>Image</th>
                                        <th>Name EN</th>
                                        {{-- <th>Name AR</th> --}}
                                        <th>Created At</th>
                                        <th>Updated AT</th>
                                        <th>Action</th>
                                        </tr>
                                    </thead>

                                        @foreach ($categories as $category)
                                            <tr>
                                                <td><a href="{{route('admin.categories.edit',$category->id)}}" class="text-bold" style=" color:#434343"><img src="{{ asset('storage/' . $category->images->first()->src) }}" alt="User Image"
                                                    class="img-fluid rounded-circle mb-3"
                                                    style="width: 96px; height: 96px; margin:auto"></a> </td>
                                                <td><a href="{{route('admin.categories.edit',$category->id)}}" class="text-bold"  style=" color:#434343">{{ $category->getTranslation('category_name', 'en') }} </a> </td>
                                                {{-- <td><a href="{{route('admin.categories.edit',$category->id)}}" class="text-bold"  style=" color:#434343">{{ $category->getTranslation('category_name', 'ar') }} </a> </td> --}}
                                                <td><a href="{{route('admin.categories.edit',$category->id)}}" class="text-bold" style=" color:#434343">{{ $category->created_at }} </a> </td>
                                                <td><a href="{{route('admin.categories.edit',$category->id)}}" class="text-bold"  style=" color:#434343">{{ $category->updated_at }} </a> </td>
                                                <td>
                                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                                        method="post" style="display: inline-block; margin-right: 10px;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            onclick="return confirm('Are you sure you want to delete this author?')"
                                                            style="border: none; background: none;">
                                                            <i class="ion-trash-a" style="color: red; font-size: 20px;"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{route('admin.categories.edit',$category->id)}}" style="display: inline-block;">
                                                        <i class="fa fa-pencil-square-o"
                                                            style="color: rgb(196, 199, 15); font-size: 20px;"></i>
                                                    </a>
                                                </td>
                                            </tr>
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


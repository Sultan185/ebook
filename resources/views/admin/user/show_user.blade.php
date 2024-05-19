@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    User Tables
                </h1>
                <ol class="breadcrumb">
                    <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Data tables</li>
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header">
                                <h3 class="box-title">Data OF Users</h3>

                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>

                                                <td><a style=" color: #434343" class="text-bold"
                                                >{{ $user->name }}</a>
                                                </td>
                                                <td><a style=" color: #434343" class="text-bold"
                                                >{{ $user->email }}</a>
                                                </td>
                                                <td><a style=" color: #434343" class="text-bold"
                                                >{{ $user->created_at }}</a>
                                                </td>
                                                <td><a style=" color: #434343" class="text-bold"
                                                >{{ $user->updated_at }}</a>
                                                </td>
                                                <td>
                                                    <form action="{{ route('admin.user.delete', $user->id) }}" method="post" style="display: inline-block; margin-right: 10px;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this author?')" style="border: none; background: none;">
                                                            <i class="ion-trash-a" style="color: red; font-size: 20px;"></i>
                                                        </button>
                                                    </form>
                                                    {{-- < style="display: inline-block;">
                                                        <i class="fa fa-pencil-square-o" style="color: rgb(196, 199, 15); font-size: 20px;"></i>
                                                    </> --}}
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


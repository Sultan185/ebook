@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Data Tables
                    <small>content tables</small>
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
                                <h3 class="box-title">Data OF Categories</h3>
                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>Name</th>
                                            <th>ِAction</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contacts as $contact)
                                            <tr>
                                                <td class="text-bold">{{ $contact->id }}</td>
                                                <td  class="text-bold">{{ $contact->email }}</td>
                                                <td class="text-bold">{{ $contact->message }}</td>
                                                <td class="text-bold">{{ $contact->user->name }}</td>
                                                <td>
                                                    <form action="{{ route('contact.delete', $contact->id) }}" method="post" style="display: inline-block; margin-right: 10px;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this author?')" style="border: none; background: none;">
                                                            <i class="ion-trash-a" style="color: red; font-size: 20px;"></i>
                                                        </button>
                                                    </form>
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

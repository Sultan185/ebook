@extends('layouts.admin')
@section('content')
    <div class="wrapper">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Data Tables
                    <small>Rateing tables</small>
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
                                <h3 class="box-title">Data OF Rateing</h3>
                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">

                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Rating</th>
                                            <th>Comment</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rates as $rate)
                                            <tr>
                                                <td>{{ $rate->id }}</td>
                                                <td>{{ $rate->rating }}</td>
                                                <td>{{ $rate->comment }}</td>
                                                <td>{{ $rate->created_at }}</td>
                                                <td>{{ $rate->updated_at }}</td>
                                                <td>
                                                    <form action="{{ route('rate.admin.updateStatus', $rate->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-control"
                                                            onchange="this.form.submit()">
                                                            <option value="pending"
                                                                {{ $rate->status === 'pending' ? 'selected' : '' }}>Pending
                                                            </option>
                                                            <option value="approved"
                                                                {{ $rate->status === 'approved' ? 'selected' : '' }}>
                                                                Approved</option>
                                                            <option value="rejected"
                                                                {{ $rate->status === 'rejected' ? 'selected' : '' }}>
                                                                Rejected</option>
                                                        </select>
                                                    </form>
                                                </td>
                                                <td>
                                                    <form action="{{ route('rate.admin.delete', $rate->id) }}" method="post" style="display: inline-block; margin-right: 10px;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this author?')" style="border: none; background: none;">
                                                            <i class="ion-trash-a" style="color: red; font-size: 25px;"></i>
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


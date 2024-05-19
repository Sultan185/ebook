@extends('layouts.app')
@section('content')
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:weight@100;200;300;400;500;600;700;800&display=swap");

        .height {
            height: 100vh
        }

        .search {
            position: relative;
            box-shadow: 0 0 40px rgba(51, 51, 51, .1)
        }

        .search input {
            height: 60px;
            text-indent: 25px;
            border: 2px solid #d6d4d4
        }

        .search input:focus {
            box-shadow: none;
            border: 2px solid blue
        }

        .search button {
            position: absolute;
            top: 5px;
            right: 5px;
            height: 50px;
            width: 110px;
            background: blue
        }
    </style>

    {{-- search container --}}
    <div class="container justify-content-center align-items-center">
        <div
            class="container mt-4"style="background:#FFCA4229;height:326px; max-width: 1040px;border-radius: 4px; border: 1px rgba(220, 225, 233, 0.40) solid">
            <div class="card-body">
                <h1
                    class="display-4"style="margin-top:50px;width:440px,height:40px;text-align: center; color: #1C2A39; font-size: 32px; font-family: Almarai; font-weight: 700; line-height: 40px; letter-spacing: 0.32px; word-wrap: break-word">
                    @lang('My books..Travel with your books to another world')
                </h1>
                <div class="row justify-content-center align-items-center"style="margin-top: 20px;">
                    <div class="card-body justify-content-center align-items-center"style="height: 96px;max-width: 632px;">
                        <div class="card" style="border-radius: 0;">
                            <div class="card-body">
                                <form action="{{ route('find') }}" method="POST">
                                    @csrf
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="input-group"> <!-- Use Bootstrap input-group for search -->
                                            <div class="form-control mr-sm-2" data-toggle="modal" data-target="#myModal"
                                                autocomplete="off">@lang('Find your book')</div>
                                            <div class="input-group-append">
                                                <span class="input-group-text" style="background: white">
                                                    <img src="{{ asset('images/icon.png') }}" alt="Search Icon"
                                                        width="14" height="14">
                                                </span>
                                            </div>
                                        </div>
                                </form>
                            </div>
                            <div id="result1" style="display: none;">
                                <ul class="list-group" id="memList1">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    {{-- cards of container --}}
    <div
        class="container d-flex flex-wrap sultan justify-content-center"style="margin-bottom:100px;margin: auto; max-width: 1150px; gap: 37px;border-radius: 4px; border: 1px  #F6F8FC solid">
        @if ($books->isEmpty())
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="d-flex flex-column align-items-center">
                            <img src="{{ asset('images/Rename.gif') }}" alt="Empty Page Image"
                                class="img-fluid rounded mt-4">
                            <p class="text-muted mt-3" style="font-size: 22px; font-family: Almarai; font-weight: 400;">
                                @lang('There is no data')</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="container justify-content-between align-items-center"
                style=" border: 1px  #F6F8FC solid;max-width:1041px;margin-top: 20px;margin-bottom:20px;">
                <div class="row  justify-content-between align-items-center">
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 22px; font-weight: 400; word-wrap: break-word">
                            @lang('View all')
                        </h2>
                    </div>
                    <div>
                        <h2 class="text-center"
                            style="color: black; font-size: 24px; font-weight: 700; word-wrap: break-word">
                            @lang('Currently popular')
                        </h2>
                    </div>
                </div>
            </div>
            <div
                class="container d-flex flex-wrap sultan justify-content-center"style="margin: auto; max-width: 1091px; gap:5px;border-radius: 4px;  border: 1px  #F6F8FC solid">
                <x-card :books="$booksWithHighRatings" />
            </div>
        @endif
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#search1').keyup(function() {
                var search = $('#search1').val();

                if (search == "") {
                    $("#memList").html("");
                    $('#result').hide();
                } else {
                    $.get("{{ route('search') }}", {
                        search: search
                    }, function(data) {
                        $('#memList1').empty().html(data);
                        $('#result1').show();
                    });
                }
            });
        });
    </script>
@endsection

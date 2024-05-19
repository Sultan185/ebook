@extends('layouts.app')

@section('content')
    <div class="container">
        {!! $page->content !!}
        <br>
    </div>
@endsection
<style>
    div {
        font-size: 18px;
        max-width: 1000px;
        margin: auto
    }

    div h2 {
        font-size: 24px;
        font-family: 'Times New Roman', Times, serif color: #333;
        text-align: center;
        padding: 18px;


    }

    div h4 {
        font-size: 18px;
        color: #2c2929;
    }

    div p {
        font-size: 16px;
        line-height: 1.5;
        color: #999;
    }

    div span {
        text-decoration: underline;
        color: #007bff;
    }
</style>

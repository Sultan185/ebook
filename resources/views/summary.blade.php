<!-- resources/views/summary.blade.php -->
@extends('layouts.app')
@section('content')

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Almarai', sans-serif;
        }
        .summary-container {
            margin: 20px;
        }
        .summary-title {
            color: #1B3764;
            font-size: 24px;
            font-weight: 700;
        }
        .summary-content {
            border: 1px solid #1B3764;
            font-size: 20px;
            padding: 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
            width: 802px;
            margin: auto
        }
    </style>


<div class="summary-container">
    <h2 class="summary-title" style="    width: 100px;
    margin: auto;
    padding-top: 20px;
    padding-bottom: 20px;">{{ $title }}</h2>
    <div class="summary-content">
        <p>{{ $summary }}</p>
    </div>
</div>

@endsection
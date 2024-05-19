@extends('layouts.app')
@section('content')
    @if ($books->isEmpty())
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                    <div class="d-flex flex-column align-items-center">
                        <img src="{{ asset('images/Rename.gif') }}" alt="Empty Page Image" class="img-fluid rounded mt-4">
                        <p class="text-muted mt-3" style="font-size: 22px; font-family: Almarai; font-weight: 400;">
                            @lang('There is no data')</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        @if ($books->count() > 0)
            @foreach ($books as $book)
                <div class="container">
                    <div class="card mb-3" style="max-width: 1041px; margin: 12px auto; border-radius: 4px;border:white">
                        <h2
                            class="d-flex justify-content-end text-right"style=" margin-right:24px;margin-top:24px;color: #1B3764; font-size:16px; font-family: Almarai; font-weight: 700;border:white;">
                            @lang('Your ratings on a book')(<a style="color: #EBBB3F"
                                href="{{ route('books.show', $book->rateable->id) }}">{{ $book->rateable->title }} </a>)
                        </h2>
                        @if ($book->comment && $book->status == 'approved')
                            @if ($book->status == 'approved')
                                <div class="card-body mb-4">
                                    <div class="d-flex align-items-center justify-content-end"style="gap: 5px;">

                                        <p class="mb-0 font-weight-bold"
                                            style=" color: #1B3764;font-size: 18px; font-family: Almarai;">
                                            {{ $book->user->name }}
                                        </p>

                                        @if (auth()->user())
                                            <img src="{{ auth()->user()->avatarUrl }}" class="rounded-circle"
                                                alt="User Image" style="width: 96px; height: 96px; border-radius: 8px;">
                                        @else
                                            <img src="{{ asset('images/default_avatar.png') }}" class="rounded-circle"
                                                alt="User Image" style="width: 96px; height: 96px; border-radius: 8px;">
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center justify-content-end"style="margin-right: 100px;">
                                        <p class="m-0 text-muted text-right"
                                            style="font-size: 16px; font-family: Almarai; color: #646E79;">
                                            {{ $book->comment }}
                                        </p>
                                    </div>

                                    <div class="d-flex justify-content-end mt-2"style="margin-right: 100px;">
                                        <div class="mr-auto">
                                            <p class="mb-0 font-weight-bold"
                                                style="color: #646E79;font-size: 14px; font-family: Almarai;">
                                                {{ $book->created_at->format('d/m/Y') }}
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p
                                                style="color: #EBBB3F; font-size: 14px; font-family: Almarai; font-weight: 400;">
                                                @lang('Ratings')({{ $book->rating }})
                                            </p>
                                            @for ($i = 1; $i <= $book->rating; $i++)
                                                <img src="{{ asset('images/Star (1).png') }}" alt="Star"
                                                    style="width: 20px; height: 20px;">
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            @endforeach
        @endif
    @endif
@endsection

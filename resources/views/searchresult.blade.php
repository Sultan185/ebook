@extends('layouts.app')
@section('content')
    {{-- 
    @if (count($books) > 0)
        <ul class="list-group">
            @foreach ($books as $book)
                <li class="list-group-item"><a href="{{ url('member/' . $book->id) }}">{{ $book->title }}</a></li>
            @endforeach
        </ul>
    @else
        <h2>No Results Found</h2>
    @endif --}}

    <div class="container"
        style="margin-top: 20px;width: 68%;height:68%;background: white;border-radius: 4px;border: 1px rgba(220, 225, 233, 0.40) solid">
        <div class="card border-0 p-4" style="background: white; border-radius: 4px; border: 1px solid;">
            @if ($books->isEmpty())
                <div
                    style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-start; gap: 10px; display: inline-flex">
                    <img src="{{ asset('images/Rename.gif') }}"
                        alt="Empty Page Image"style="margin-bottom: 58px;margin-top: 7px;height: 270.65px;padding-top: 11px;width: 204px;margin: auto;border-radius: 8px">

                </div>
                <div
                    style="margin-right: 400px;text-align: right;color: #C1C1C1;font-size: 22px;font-family: Almarai;font-weight: 400;word-wrap: break-word">
                    No Results Found </div>
            @else
                <div class="d-flex justify-content-between align-items-center">
                    <div>

                        <h2
                            class="text-right "style="text-align: right; color: black; font-size: 22px; font-family: Almarai; font-weight: 400; line-height: 28px; word-wrap: break-word">
                            @lang('Search Results')</h2>
                    </div>
                </div>
                <div
                    class="d-flex justify-content-start align-items-start mt-4"style="width: 100%; height: 100%; justify-content: flex-start; align-items: flex-start; gap: 26px; display: inline-flex">
                  
                    @foreach ($books as $book)
                        <div class="card" style="width: 224px;">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $book->images->first()->src) }}" class="card-img-top"
                                    alt="Book Cover" style="height: 296.65px; border-radius: 8px">
                            </div>
                            <div
                                class="card-body text-right"style="width: 100%; height: 100%; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; flex-direction: column; justify-content: center; align-items: flex-end; gap: 16px; display: inline-flex">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div
                                        style="margin-top: 9.6px;width: 100%; height: 100%; justify-content: space-between; align-items: center; display: inline-flex">
                                        <div class="d-flex align-items-center">
                                            <button id="saveButton1" type="button" class="submit1"
                                                data-book-id1="{{ $book->id }}"
                                                data-book-route="{{ route('book.saved', $book) }}">
                                                <img id="saveImage1" src="{{ asset('images/save.png') }}" class="mr-2"
                                                    style="width: 18.33px; height: 20px; left: 12px; position: absolute" />
                                                @if (auth()->user()->booksWhoSaved->contains($book))
                                                    <img id="saveImage1" src="{{ asset('images/bookmark.png') }}"
                                                        class="mr-2"
                                                        style="width: 18.33px; height: 20px; left: 12px; position: absolute" />
                                                @endif
                                            </button>

                                            <div
                                                class="text-muted"style="text-align: right; color: #646E79; font-size: 12px; font-family: Almarai; font-weight: 400; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word">
                                                <a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <img src="{{ asset('images/Group.svg') }}" class="mr-2"
                                        style="width: 18.33px; height: 20px; left: 130px; position: absolute" />

                                    <div
                                        style="width: 100%; text-align: right; color: black; font-size: 16px; font-family: Almarai; font-weight: 700; line-height: 20px; letter-spacing: 0.40px; word-wrap: break-word">
                                        {{ $book->category->category_name }} </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center mt-2"style="width: 100%; height: 100%; justify-content: space-between; align-items: center; display: inline-flex">
                                    <div
                                        style="color: #5C6A79; font-size: 14px; font-family: Almarai; font-weight: 400; word-wrap: break-word">
                                        ({{ $book->ratings->count() }})
                                        @lang('rating')</div>

                                    @for ($i = 1; $i <= 5; $i++)
                                        @if (
                                            $i <=
                                                \App\Models\Rating::where(['rateable_id' => $book->id, 'status' => 'approved'])->pluck('rating')->avg())
                                            <img src="{{ asset('images/Star (1).png') }}" alt=""
                                                style="justify-content: flex-start; align-items: flex-start; gap: 4px; display: flex">
                                        @else
                                            <img src="{{ asset('images/Star (4).png') }}" alt=""
                                                style="justify-content: flex-start; align-items: flex-start; gap: 4px; display: flex">
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

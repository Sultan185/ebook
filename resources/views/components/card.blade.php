@props(['books', 'route'])

@php
    $cardsPerRow = 7;
@endphp

<div class="row"
    style="width: 100%; height: 100%; justify-content: center; align-items: center; gap: 24px; display: inline-flex;">

@if (is_array($books) || is_object($books))

    @foreach ($books as $book)

        @if ($book->status == 'approved')
            <div class="col-md-1.5">
                <div class="card book-card"
                    style=" background: transparent;width: 153px; border: #F6F8FC ;margin-bottom:24px">
                    <a href="{{ route('books.show', $book->id) }}" class="hevor" style="text-decoration: none;">
                        <img src="{{ asset('storage/' . $book->images->first()->src) }}" class="card-img-top"
                            alt="..."
                            style="width: 153px; height: 230px; object-fit: cover; border-radius: 8px; padding: 3px;">
                    </a>
                    <div class="card-body" style="padding: 0px; margin-top: 8px;">
                        <div class="d-flex justify-content-between align-items-start" style="gap: 4px; padding: 3px;">
                            <button id="saveButton1" type="button" class="submit1"
                                style="border-color: white; border-radius: 0;" data-book-id1="{{ $book->id }}"
                                data-book-route="{{ route('book.saved', $book) }}">
                                @if (auth()->user())
                                    <img id="saveImage1"
                                        src="{{ auth()->user()->booksWhoSaved->contains($book)? asset('images/bookmark.png'): asset('images/save.png') }}"
                                        style="width: 18.33px; height: 18.33px;" />
                                @endif
                            </button>
                            <p class="card-text "
                                style=" max-width: 100%; height: auto; text-align: right; color: #646E79; font-size: 10px; font-family: Almarai; font-weight: 400; line-height: 16px; letter-spacing: 0.40px; word-wrap: break-word;">
                                {{ $book->author->name }}
                            </p>
                        </div>
                        <h5 class="card-title"
                            style="margin-top: 8px;width: 153px;text-align: right; color: black; font-size: 12px; font-family: Almarai; font-weight: 700; line-height: 20px; letter-spacing: 0.40px; word-wrap: break-word;">
                            @php
                                $title = $book->title;
                                $spacePosition = strpos($title, ' ', strpos($title, ' ', strpos($title, ' ', +1) + 1) + 1);

                                if ($spacePosition !== false) {
                                    $firstPart = substr($title, 0, $spacePosition);
                                    $remainingText = substr($title, $spacePosition);
                                } else {
                                    $firstPart = $title;
                                    $remainingText = '';
                                }
                            @endphp
                            <span style="    padding: 4px;
                            "
                                id="partial-title-{{ $book->id }}">{{ $firstPart }}</span>
                            @if (!empty($remainingText))
                                <span id="full-title-{{ $book->id }}"
                                    style="display: none;">{{ $remainingText }}</span>
                                <button id="read-more-button-{{ $book->id }}"
                                    onclick="toggleReadMore({{ $book->id }})">..</button>
                            @endif
                        </h5>
                        <div class="d-flex justify-content-between align-items-center"
                            style="margin-top: 8.5px;display: inline-flex; padding:4px">
                            <p class="card-text mb-0"
                                style="color: #5C6A79; font-size: 12px; font-family: Almarai; font-weight: 400; word-wrap: break-word;">
                                @lang('rating')({{ $book->ratings->where('status', 'approved')->count() }})
                            </p>
                            <div class="d-flex gap-4 align-items-center"
                                style="width: 100%; height: 100%; justify-content: flex-end; gap: 4px; display: inline-flex;">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if (
                                        $i <=
                                            \App\Models\Rating::where(['rateable_id' => $book->id, 'status' => 'approved'])->pluck('rating')->avg())
                                        <img src="{{ asset('images/Star (1).png') }}" alt=""
                                            style="width: 12px; height: 12px;">
                                    @else
                                        <img src="{{ asset('images/Star (4).png') }}" alt=""
                                            style="width: 12px; height: 12px;">
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
    @else
    <div
    class="container d-flex flex-wrap sultan justify-content-center"style="margin-bottom:100px;margin: auto; max-width: 1150px; gap: 37px;border-radius: 4px; border: 1px  #F6F8FC solid">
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
        <div class="container justify-content-between align-items-center"
            style=" border: 1px  #F6F8FC solid;max-width:1041px;margin-top: 20px;margin-bottom:20px;">
    
        </div>

</div>
    @endif

</div>

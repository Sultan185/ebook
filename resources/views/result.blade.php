@if (isset($books) && count($books) > 0)
    @foreach ($books as $book)
        <li class="list-group-item"><a href="{{ url('member/' . $book->id) }}">{{ $book->title }}</a></li>
    @endforeach
@else
    <li class="list-group-item" style="position: sticky;">No Results Found</li>
@endif

<a onclick="noteDetails({{$noteId}}, this)" class="col border border-0 taskCard blackOlive d-flex flex-wrap justify-content-between align-items-center rounded-4 p-2 gap-2 ">
    <h5 class="titleColor ms-4 font-size-2 ">{{$noteTitle}}</h1>
        @if ($noteChecked != 0)
        <form action="{{route('undoneTask', ['id' => $noteId])}}" method="POST">
            @csrf
            <button type="submit" class="btn brunswickGreen ps-4 me-3 text-light fw-bold" id="check-inButton">X</button>
        </form>
        @else 
        <form action="{{route('doneTask', ['id' => $noteId])}}" method="POST">
            @csrf
            <button type="submit" class="btn brunswickGreen p-4 me-3" id="check-inButton"></button>
        </form>
        @endif
    </a>
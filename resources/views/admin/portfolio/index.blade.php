<h1>Portfolio Admin</h1>

<a href="/admin/portfolio/create">
    Tambah Portfolio
</a>

<hr><br>

@foreach($portfolio as $item)

<div style="margin-bottom:40px;">

    <img src="{{ asset('storage/' . $item->image) }}" width="250">

    <h2>{{ $item->title }}</h2>

    <p>{{ $item->description }}</p>

    <a href="/admin/portfolio/{{ $item->id }}/edit">
        Edit
    </a>

    <form action="/admin/portfolio/{{ $item->id }}" method="POST">

        @csrf
        @method('DELETE')

        <button type="submit">
            Delete
        </button>

    </form>

</div>

<hr>

@endforeach
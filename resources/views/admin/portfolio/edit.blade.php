<h1>Edit Portfolio</h1>

<form action="/admin/portfolio/{{ $portfolio->id }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <input 
        type="text" 
        name="title"
        value="{{ $portfolio->title }}"
    >

    <br><br>

    <textarea name="description">{{ $portfolio->description }}</textarea>

    <br><br>

    <img src="{{ asset('storage/' . $portfolio->image) }}" width="200">

    <br><br>

    <input type="file" name="image">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>
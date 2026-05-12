<h1>Tambah Portfolio</h1>

<form action="/admin/portfolio" method="POST" enctype="multipart/form-data">

    @csrf

    <input type="text" name="title" placeholder="Judul">

    <br><br>

    <textarea name="description" placeholder="Deskripsi"></textarea>

    <br><br>

    <input type="file" name="image">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>
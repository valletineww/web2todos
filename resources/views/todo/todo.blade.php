<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Belajar Todo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mb-3">
        <div class="m-3">
            <a href="/todo/create" class="btn btn-success" >Tambah Todo</a>
        </div>
    @foreach ($todos as $value)
    <div class="card">
  <div class="card-body">
  <p>{{ $value->category }}</p>
  <p>{{ $value->name }}</p>
  <p>{{ $value->email }}</p>
  <p>{{ $value->title }}</p>
  <p>{{ $value->description }}</p>
    <a href="{{ route('todo.edit', $todo->id) }}" class="btn btn-warning">Ubah</a>
    <a href="/todo/delete/{{ $todo->id }}" class="btn btn-danger">Hapus</a>
  </div>
</div>
    @endforeach
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
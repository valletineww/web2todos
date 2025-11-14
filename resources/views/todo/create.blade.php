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
        <form method="POST" action="/todo/store">
          @csrf 
          
  <div class="mb-3">
    <label for="category" class="form-label">Kategori</label>
   <select class="form-select"  name="todo_category_id" id="todo_category_id">
  <option selected>Open this select menu</option>
  @foreach ($todocategories as $value)
  <option value="{{$value->id}}">{{$value->category}}</option>
  @endforeach
</select>
</div>
<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" class="form-control" id="title" name="title">
</div>
  <div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <input type="text" class="form-control" id="description" name="description">
</div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
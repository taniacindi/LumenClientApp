<!DOCTYPE html>
<html>
<head>
    <title>Tambah Post</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Tambah Post</h1>

        <form action="/posts/store" method="POST">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required minlength="5">
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="4" required minlength="10"></textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <div class="form-group">
                <label>User ID</label>
                <input type="number" name="user_id" class="form-control" value="1" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</body>
</html>

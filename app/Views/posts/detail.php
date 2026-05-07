<!DOCTYPE html>
<html>
<head>
    <title>Detail Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <a href="/" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card p-4 shadow">

        <!-- 🔥 TAMBAHKAN GAMBAR DI SINI -->
        <img src="<?= $post['image'] 
            ? base_url('uploads/'.$post['image']) 
            : 'https://via.placeholder.com/800x300'; ?>" 
            class="img-fluid mb-3 rounded">

        <h2><?= $post['title']; ?></h2>

        <p class="text-muted mt-3">
            <?= $post['content']; ?>
        </p>

    </div>

</div>

</body>
</html>
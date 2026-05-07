<!DOCTYPE html>
<html>
<head>
    <title>MyBlog</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }

        .navbar {
            background: linear-gradient(90deg, #0f2027, #203a43, #2c5364);
        }

        .hero {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            padding: 50px;
            border-radius: 15px;
            text-align: center;
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card img {
            border-radius: 10px;
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url() ?>">MyBlog</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Hero -->
    <div class="hero mb-4">
        <h1>🌸 Flower Blog</h1>
        <p>Segala hal tentang bunga dan keindahannya</p>
    </div>

    <!-- List Post -->
    <div class="row">
        <?php foreach($posts as $post): ?>
            <div class="col-md-4 mb-4">
                <a href="/post/<?= $post['id']; ?>" style="text-decoration:none; color:black;">
                    <div class="card p-3 h-100">

                        <!-- ✅ GAMBAR FIX -->
                        <img src="<?= $post['image'] 
                            ? base_url('uploads/'.$post['image']) 
                            : 'https://via.placeholder.com/400x200'; ?>" 
                            class="img-fluid mb-3">

                        <!-- JUDUL -->
                        <h5><?= $post['title']; ?></h5>

                        <!-- ISI -->
                        <p class="text-muted">
                            <?= substr($post['content'], 0, 100); ?>...
                        </p>

                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
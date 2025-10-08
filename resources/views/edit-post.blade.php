<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit Post - {{ $post->title ?? 'Post' }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background: linear-gradient(180deg,#f7fbff 0%, #ffffff 100%); min-height:100vh; }
        .card-hero { background: linear-gradient(135deg,#6dd3ff 0%, #7b61ff 100%); color: #fff; border: none; box-shadow: 0 10px 30px rgba(99,102,241,.12); }
        .form-control:focus { box-shadow: none; border-color: #7b61ff; }
        .img-preview { max-height: 160px; object-fit: cover; border-radius: .5rem; border: 1px solid rgba(0,0,0,.06); }
        .tag-note { font-size: .85rem; color: #6b7280; }
        .btn-gradient { background: linear-gradient(90deg,#7b61ff,#6dd3ff); color: #fff; border: none; }
        .invalid-feedback { display:block; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div style="background: rgba(255,255,255,0.45); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border-radius: 12px; border: 1px solid rgba(255,255,255,0.6); box-shadow: 0 10px 30px rgba(75,85,99,0.08); padding: 1.6rem;">
                    <h2 class="h4 mb-3" style="color:#334155;">Edit Post</h2>

                    <form action="/posts-edit/{{$post->id}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label" style="color:#475569;">Title</label>
                            <input id="title" type="text" name="title" value="{{ $post->title }}" class="form-control" style="background: linear-gradient(180deg, rgba(255,255,255,0.6), rgba(250,250,255,0.5)); border: 1px solid rgba(99,102,241,0.12); color:#0f172a;">
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label" style="color:#475569;">Body</label>
                            <textarea id="body" name="body" rows="6" class="form-control" style="background: linear-gradient(180deg, rgba(255,255,255,0.6), rgba(250,250,255,0.5)); border: 1px solid rgba(99,102,241,0.12); color:#0f172a; min-height:140px; resize:vertical;">{{ $post->body }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-gradient w-100" style="padding:.6rem 1rem; border-radius:8px;">Update Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Image preview
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput) {
        imageInput.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => imagePreview.src = reader.result;
            reader.readAsDataURL(file);
        });
    }

    // Autosize textarea
    const autosize = (el) => {
        el.style.height = 'auto';
        el.style.height = (el.scrollHeight) + 'px';
    };
    document.querySelectorAll('textarea').forEach(t => {
        autosize(t);
        t.addEventListener('input', () => autosize(t));
    });
</script>
</body>
</html>
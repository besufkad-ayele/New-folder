<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration and Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 350px;
            margin: 40px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 18px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 6px;
            font-size: 15px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            padding: 8px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
        }
        button {
            padding: 8px 18px;
            border: none;
            border-radius: 4px;
            background: #3498db;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #217dbb;
        }
        .divider {
            height: 1px;
            background: #eee;
            margin: 30px 0;
        }
    </style>
</head>
<body>

    @auth 
    <style>
        /* Import modern fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@400;600&display=swap');

        :root{
            --bg: #ffffff;
            --card: #ffffff;
            --accent-1: #4f46e5; /* indigo */
            --accent-2: #06b6d4; /* teal */
            --muted: #475569;    /* slate muted */
            --surface: rgba(2,6,23,0.04);
            --glass: rgba(2,6,23,0.03);
            --glass-2: rgba(2,6,23,0.06);
            --text: #0b1220;
        }

        /* Base adjustments to blend with existing layout */
        body {
            font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: var(--text);
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .post-layout {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 20px;
            align-items: start;
            margin-top: 18px;
        }

        @media (max-width: 980px) {
            .post-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Card base */
        .post-form, .post-list {
            background: var(--card);
            border: 1px solid rgba(2,6,23,0.06);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(2,6,23,0.04);
            backdrop-filter: none;
        }

        .post-form h3 {
            margin-top: 0;
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.2px;
            font-size: 20px;
            margin-bottom: 12px;
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        label {
            display:block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        input[type="text"], textarea {
            width:100%;
            padding: 10px 12px;
            margin-bottom: 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.04);
            background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.00));
            color: #eaf2ff;
            outline: none;
            font-size: 14px;
            transition: box-shadow 160ms ease, transform 160ms ease, border-color 160ms ease;
            resize: vertical;
        }

        input[type="text"]:focus, textarea:focus {
            box-shadow: 0 6px 18px rgba(124,92,255,0.12);
            border-color: rgba(124,92,255,0.9);
            transform: translateY(-1px);
        }

        .btn-group { display:flex; gap:10px; align-items:center; margin-top:8px; }

        /* Primary & secondary modern buttons */
        .btn-primary {
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            border: none;
            color: #081022;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(124,92,255,0.18);
            transition: transform 140ms ease, box-shadow 140ms ease, opacity 140ms;
        }
        .btn-primary:hover { transform: translateY(-3px); opacity: 0.98; }
        .btn-ghost {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.06);
            color: var(--muted);
            padding: 10px 14px;
            border-radius: 10px;
            cursor: pointer;
        }

        /* Post list header */
        .post-list h3 {
            margin-top: 0;
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #fff;
            margin-bottom: 10px;
        }

        /* Post item card */
        .post-item {
            background: linear-gradient(180deg, rgba(255,255,255,0.015), rgba(255,255,255,0.01));
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 12px;
            border: 1px solid rgba(255,255,255,0.03);
            transition: transform 160ms ease, box-shadow 160ms ease;
        }
        .post-item:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(2,6,23,0.6);
        }

        .post-item h4 {
            margin: 0 0 8px 0;
            font-size: 16px;
            color: #210d0d;
            font-weight: 700;
        }
        .post-item p {
            margin: 0 0 8px 0;
            color: rgba(14, 25, 43, 0.85);
            line-height: 1.5;
            font-size: 14px;
        }

        .post-meta {
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
            display:flex;
            gap:8px;
            align-items:center;
        }

        .meta-badge {
            background: linear-gradient(90deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            padding: 6px 8px;
            border-radius: 8px;
            font-size: 12px;
            color: var(--muted);
            border: 1px solid rgba(255,255,255,0.02);
        }

        .post-actions {
            margin-top: 10px;
            display:flex;
            gap:8px;
            align-items:center;
        }

        .small-btn {
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
            transition: transform 120ms ease, box-shadow 120ms;
            color: #081022;
        }
        .small-btn.edit {
            background: linear-gradient(90deg,#ffd166,#ffb26b);
            box-shadow: 0 8px 20px rgba(255,157,47,0.12);
        }
        .small-btn.delete {
            background: linear-gradient(90deg,#ff6b6b,#ff4d6d);
            box-shadow: 0 8px 20px rgba(255,77,109,0.12);
        }
        .small-btn:hover { transform: translateY(-3px); }

        /* Smaller action variants */
        .small-action {
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            color: #081022;
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            box-shadow: 0 8px 24px rgba(124,92,255,0.12);
        }

        /* Tidy the inline logout button placement */
        .logout-btn {
            position: fixed !important;
            top: 14px !important;
            right: 14px !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            border-radius: 10px !important;
            z-index: 9999 !important;
            box-shadow: 0 8px 24px rgba(2,6,23,0.6) !important;
            background: linear-gradient(90deg,#ff6b6b,#ff4d6d) !important;
            color: #fff !important;
            border: none !important;
        }

        /* Fine-tune form resets */
        button:active, input:active { transform: translateY(0); }
        a { text-decoration: none; }
        form { margin: 0; }
    </style>

    <div class="post-layout" style="margin-top:14px;">
        <div class="post-form">
            <h3>Create Blog Post</h3>
            <form action="/create-post" method="POST">
                @csrf
                <label for="post-title">Title</label>
                <input type="text" id="post-title" name="title" required placeholder="A short, punchy headline">

                <label for="post-body">Body</label>
                <textarea id="post-body" name="body" rows="6" required placeholder="Write something meaningful..."></textarea>

                <div class="btn-group">
                    <button type="submit" class="small-action">Publish</button>
                    <button type="reset" class="btn-ghost">Clear</button>
                </div>
            </form>
        </div>

        <div class="post-list">
            <h3>Your Posts</h3>

            @if(isset($posts) && $posts->count())
                @foreach($posts as $post)
                    <article class="post-item">
                        <h4>{{ $post->title }}</h4>
                        <p>{{ \Illuminate\Support\Str::limit($post->body, 220) }}</p>
                        <div class="post-meta">
                            <span class="meta-badge">Published {{ $post->created_at->diffForHumans() }}</span>
                            <span class="meta-badge">by {{ $post->user->name }}</span>
                        </div>
                        <div class="post-actions">
                            <a href="/posts-edit/{{ $post->id }}"><button type="button" class="small-btn edit">Edit</button></a>
                            <form action="/posts-delete/{{ $post->id }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="small-btn delete">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            @else
                <p style="color:var(--muted)">No posts yet. Create the first one using the form.</p>
            @endif
        </div>
    </div>

    <div class="divider" style="margin-top:18px;opacity:0.06;border-top:1px solid rgba(255,255,255,0.02)"></div>

            {{-- loggout part of the page --}}

    <style>
        /* background image for the page */
        body {
            background-image: url('/images/bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* make containers slightly translucent so background shows through */
        .container {
            background: rgba(255,255,255,0.92);
        }

        /* layout for register/login: side-by-side on wider screens, stacked on small screens */
        .two-up {
            display: flex;
            gap: 18px;
            align-items: flex-start;
        }
        .two-up .box {
            flex: 1 1 0;
            min-width: 0;
        }

        /* responsive switch */
        @media (max-width: 700px) {
            .two-up {
                flex-direction: column;
            }
        }

        /* small style for logout button to match other buttons */
        .logout-btn {
            padding: 8px 18px;
            border: none;
            border-radius: 4px;
            background: #e74c3c;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
        }
    </style>

    <div class="container">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>You are logged in.</p>
        <form action="/logout" method="POST">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>

    @else

    <style>
    .auth-layout {
        display: flex;
        gap: 24px;
        align-items: stretch;
        margin-top: 16px;
    }
    .auth-left {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }
    .auth-card {
        width: 100%;
        max-width: 440px;
        background: rgba(255,255,255,0.98);
        padding: 28px;
        border-radius: 10px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }
    .auth-image {
        flex: 1;
        background-image: url('https://images.pexels.com/photos/31554279/pexels-photo-31554279.jpeg');
        background-size: cover;
        background-position: center;
        border-radius: 10px;
        min-height: 480px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        overflow: hidden;
    }
    .auth-image .overlay {
        background: linear-gradient(135deg, rgba(0,0,0,0.45), rgba(0,0,0,0.25));
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        max-width: 360px;
    }
    @media (max-width: 900px) {
        .auth-layout { flex-direction: column; }
        .auth-image { min-height: 260px; order: -1; }
        .auth-left { padding: 18px; }
    }
    .form-toggle { font-size: 14px; color: #555; text-align: center; margin-top: 12px; }
    .form-toggle a { color: #3498db; text-decoration: none; }
    .image-action {
        display:inline-block;
        padding:8px 14px;
        border-radius:6px;
        background:rgba(255,255,255,0.12);
        color:#fff;
        text-decoration:none;
        border:1px solid rgba(255,255,255,0.08);
    }
    </style>

    <div class="auth-layout">
        <div class="auth-left">
            <div class="auth-card">
                <h2 style="text-align:center;margin-bottom:12px">Welcome</h2>

                <div id="login-box">
                    <form action="/login" method="POST">
                        @csrf
                        <label for="loginname">Name</label>
                        <input type="text" id="loginname" name="loginname" required>

                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="loginpassword" required>

                        <div class="btn-group" style="margin-top:8px;justify-content:space-between">
                            <button type="submit">Login</button>
                            <button type="reset">Reset</button>
                        </div>
                    </form>
                    <p class="form-toggle">Don't have an account? <a href="#" id="show-register">Register</a></p>
                </div>

                <div id="register-box" style="display:none">
                    <form action="/register" method="POST">
                        @csrf
                        <label for="reg-name">Name</label>
                        <input type="text" id="reg-name" name="name" required>

                        <label for="reg-email">Email</label>
                        <input type="email" id="reg-email" name="email" required>

                        <label for="reg-password">Password</label>
                        <input type="password" id="reg-password" name="password" required>

                        <div class="btn-group" style="margin-top:8px;justify-content:space-between">
                            <button type="submit">Register</button>
                            <button type="reset">Reset</button>
                        </div>
                    </form>
                    <p class="form-toggle">Already have an account? <a href="#" id="show-login">Login</a></p>
                </div>
            </div>
        </div>

        <div class="auth-image" role="img" aria-label="Inspiring community image">
            <div class="overlay">
                <h3 style="margin:0 0 8px 0">Join the Community</h3>
                <p style="margin:0 0 12px 0;line-height:1.4">Create and share posts, follow creators, and be part of the conversation.</p>
                <a class="image-action" href="/register" target="_blank" rel="noopener noreferrer">Publish ideas in seconds — reach readers and spark conversations.</a>
            </div>
        </div>
                
    </div>
    <div class="auth-image" role="region" aria-label="Recent posts">
            <div class="overlay" style="background: rgba(255,255,255,0.98); color:#0b1220; padding:20px; max-width:100%; border-radius:10px; box-shadow:0 8px 30px rgba(0,0,0,0.08);">
            <h3 style="margin:0 0 14px 0; color:#0b1220; font-family: 'Playfair Display', serif; font-size:20px;">Recent Posts</h3>

            <div style="display:flex; flex-direction:column; gap:12px; max-height:420px; overflow:auto; padding-right:6px;">
                @if(isset($posts) && $posts->count())
                @foreach($posts as $post)
                    <article class="post-item" style="background:#fff; border-radius:8px; padding:12px; margin:0; border:1px solid rgba(11,17,32,0.04); box-shadow:0 6px 18px rgba(2,6,23,0.04);">
                    <h4 style="margin:0 0 8px 0; font-size:16px; color:#0b1220; font-weight:700;">{{ $post->title }}</h4>
                    <p style="margin:0 0 8px 0; color:#334155; line-height:1.4; font-size:14px;">{{ \Illuminate\Support\Str::limit($post->body, 300) }}</p>
                    <div style="font-size:13px; color:#64748b; display:flex; gap:8px; align-items:center;">
                        <span style="background:rgba(99,102,241,0.06); padding:6px 8px; border-radius:8px; color:#334155; font-weight:600;">Published {{ $post->created_at->diffForHumans() }}</span>
                        <span style="color:#64748b;">by {{ $post->user->name ?? 'Unknown' }}</span>
                    </div>
                    </article>
                @endforeach
                @else
                <p style="color:#334155; margin:0">No posts yet.</p>
                @endif
            </div>
            </div>
        </div>

    <script>
        (function(){
            var showRegister = document.getElementById('show-register');
            var showLogin = document.getElementById('show-login');
            var loginBox = document.getElementById('login-box');
            var registerBox = document.getElementById('register-box');

            if (showRegister) {
                showRegister.addEventListener('click', function(e){
                    e.preventDefault();
                    loginBox.style.display = 'none';
                    registerBox.style.display = 'block';
                });
            }
            if (showLogin) {
                showLogin.addEventListener('click', function(e){
                    e.preventDefault();
                    registerBox.style.display = 'none';
                    loginBox.style.display = 'block';
                });
            }
        })();
    </script>
    @endauth

</body>
</html>

























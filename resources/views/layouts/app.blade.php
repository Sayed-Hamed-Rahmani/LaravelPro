<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بازار املاک هرات</title>
    <style>
        body{font-family:Tahoma,Arial,sans-serif;background:#f5f7fb;color:#222;margin:0}
        .container{max-width:1200px;margin:0 auto;padding:16px}
        .nav{background:#0f172a;padding:12px 0}
        .nav a{color:#fff;text-decoration:none;margin-left:14px;font-size:14px}
        .card{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:16px}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px}
        .badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:12px}
        .b-green{background:#dcfce7;color:#166534}.b-yellow{background:#fef9c3;color:#854d0e}.b-red{background:#fee2e2;color:#991b1b}
        .btn{padding:8px 12px;border:0;border-radius:8px;cursor:pointer;text-decoration:none;display:inline-block}
        .btn-primary{background:#2563eb;color:white}.btn-secondary{background:#64748b;color:white}.btn-danger{background:#dc2626;color:white}
        .row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
        input,select,textarea{width:100%;padding:8px;border:1px solid #d1d5db;border-radius:8px;box-sizing:border-box}
        .alert{padding:10px;border-radius:8px;background:#dcfce7;color:#166534;margin-bottom:12px}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-bottom:12px}
        .stat{background:white;border-radius:10px;padding:12px;text-align:center}
        .modal{position:fixed;inset:0;background:rgba(0,0,0,.5);display:none;align-items:center;justify-content:center;padding:16px}
        .modal-content{background:white;max-width:760px;width:100%;max-height:90vh;overflow:auto;border-radius:12px;padding:16px}
        @media (max-width: 768px){.row{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container">
            <a href="{{ route('properties.index') }}">خانه</a>
            <a href="{{ route('properties.create') }}">ثبت ملک</a>
            <a href="{{ route('owner.dashboard') }}">داشبورد مالک</a>
        </div>
    </nav>
    <div class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>

<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Вход — Гик-барахолка</title>
<style>body{font:16px Arial;background:#f3f4f6;display:grid;place-items:center;min-height:100vh}.card{background:white;padding:32px;border-radius:14px;width:min(380px,90vw);box-shadow:0 8px 30px #0001}label{display:block;margin:14px 0 6px}input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #ddd;border-radius:8px}button{margin-top:20px;width:100%;padding:12px;background:#24243a;color:white;border:0;border-radius:8px} .error{color:#b42318}</style></head>
<body><main class="card"><h1>Гик-барахолка</h1><p>Вход в панель модератора</p>
@if($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ route('login') }}">@csrf
<label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
<label for="password">Пароль</label><input id="password" name="password" type="password" required>
<button type="submit">Войти</button></form></main></body></html>
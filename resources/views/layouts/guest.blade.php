<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NovaMind AI</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body style="margin:0;font-family:Poppins,sans-serif;">

<div style="

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:linear-gradient(135deg,#020617,#0f172a,#1e3a8a);

padding:30px;

">

<div style="

width:100%;

max-width:1050px;

display:flex;

background:rgba(15,23,42,.75);

backdrop-filter:blur(18px);

border-radius:25px;

overflow:hidden;

box-shadow:0 20px 60px rgba(0,0,0,.5);

border:1px solid rgba(255,255,255,.08);

">

<!-- LEFT -->

<div style="

width:50%;

padding:70px;

display:flex;

flex-direction:column;

justify-content:center;

color:white;

background:linear-gradient(180deg,#2563eb,#0f172a);

">

<h1 style="

font-size:52px;

margin-bottom:10px;

">

🤖 NovaMind AI

</h1>

<h2 style="

font-size:28px;

font-weight:600;

margin-bottom:25px;

">

Welcome Back

</h2>

<p style="

font-size:17px;

line-height:1.9;

color:#d1d5db;

">

Your personal AI Assistant.

Create chats, generate code, ask anything and boost your productivity with NovaMind AI.

</p>

<div style="margin-top:45px;display:flex;gap:12px;">

<div style="width:14px;height:14px;border-radius:50%;background:#00d4ff;"></div>

<div style="width:14px;height:14px;border-radius:50%;background:#2563eb;"></div>

<div style="width:14px;height:14px;border-radius:50%;background:white;"></div>

</div>

</div>

<!-- RIGHT -->

<div style="

width:50%;

padding:60px;

background:#111827;

display:flex;

align-items:center;

">

<div style="width:100%;">

{{ $slot }}

</div>

</div>

</div>

</div>

</body>

</html>
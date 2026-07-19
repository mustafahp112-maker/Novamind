<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NovaMind Dashboard</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body style="margin:0;background:#0b1120;color:white;font-family:Arial,Helvetica,sans-serif;">

<div style="
display:flex;
height:100vh;
">

    <!-- Sidebar -->

    <aside style="
    width:270px;
    background:#111827;
    padding:25px;
    display:flex;
    flex-direction:column;
    border-right:1px solid #1f2937;
    ">

        <h1 style="
        margin:0;
        color:#3b82f6;
        font-size:30px;
        ">
            🤖 NovaMind
        </h1>

        <p style="color:#94a3b8;">
            AI Assistant
        </p>

        <a href="{{ route('ai') }}" style="
        margin-top:30px;
        text-decoration:none;
        background:#2563eb;
        color:white;
        padding:15px;
        border-radius:12px;
        text-align:center;
        font-weight:bold;
        ">
            🚀 Open NovaMind
        </a>

        <div style="
        margin-top:40px;
        color:#94a3b8;
        ">

            <p>💬 Unlimited Chats</p>
            <p>⚡ Fast AI</p>
            <p>🧠 Smart Assistant</p>
            <p>📂 Chat History</p>

        </div>

        <div style="margin-top:auto;">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button style="
                width:100%;
                padding:14px;
                border:none;
                border-radius:12px;
                background:#ef4444;
                color:white;
                cursor:pointer;
                font-size:16px;
                ">
                    Logout
                </button>

            </form>

        </div>

    </aside>



    <!-- Main -->

    <main style="
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    ">

        <div style="
        width:800px;
        ">

            <h1 style="
            font-size:55px;
            margin-bottom:10px;
            ">

                Welcome 👋

            </h1>

            <h2 style="
            color:#60a5fa;
            font-size:28px;
            ">

                {{ Auth::user()->name }}

            </h2>

            <p style="
            color:#94a3b8;
            font-size:20px;
            margin-top:25px;
            line-height:1.8;
            ">

                Welcome to NovaMind AI.

                Create intelligent conversations, generate code,
                write emails, summarize documents and ask anything
                using powerful AI.

            </p>

            <a href="{{ route('ai') }}" style="
            display:inline-block;
            margin-top:35px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            padding:18px 35px;
            border-radius:14px;
            font-size:18px;
            font-weight:bold;
            ">

                Start Chatting →

            </a>

        </div>

    </main>

</div>

</body>
</html>
    <!DOCTYPE html>
    <html lang="en">
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>NovaMind AI</title>

        @vite(['resources/css/app.css','resources/js/app.js'])

    </head>

    <body>

    <div class="container">

        <!-- ================= Sidebar ================= -->

        <aside class="sidebar">

            <div>

                <div class="logo">
                    🤖 NovaMind
                </div>

                <button class="new-chat" onclick="newChat()">
                    + New Chat
                </button>

                <div class="search-box">

                    <input
                        id="searchChat"
                        type="text"
                        placeholder="Search chats...">

                </div>

                <div
                    id="history"
                    class="history">

                </div>

            </div>





            <!-- User -->

            <div class="sidebar-bottom">

                <div class="user-card">

                    <div class="profile">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                    <div class="user-info">

                        <div class="user-name">

                            {{ Auth::user()->name }}

                        </div>

                        <div class="user-email">

                            {{ Auth::user()->email }}

                        </div>

                    </div>

                </div>



                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        class="logout-btn">

                        Logout

                    </button>

                </form>

            </div>

        </aside>





        <!-- ================= Main ================= -->

        <main class="main">



            <header class="topbar">

                <div>

                    <h2>

                        NovaMind AI

                    </h2>

                    <span>

                        Powered by Groq AI

                    </span>

                </div>

            </header>





            <!-- Chat -->

            <section
                id="chatBox"
                class="chat-box">



                <div class="welcome">

                    <div class="welcome-icon">

                        🤖

                    </div>

                    <h1>

                        Welcome {{ Auth::user()->name }}

                    </h1>

                    <p>

                        Ask anything.

                        Generate code.

                        Write emails.

                        Solve problems.

                        Chat with AI.

                    </p>

                </div>

            </section>





            <!-- Footer -->

            <footer class="chat-footer">

                <div class="input-box">

                    <input

                        id="message"

                        type="text"

                        placeholder="Message NovaMind..."

                    >

                    <button

                        class="send-btn"

                        onclick="sendMessage()">

                        ➜

                    </button>

                </div>

            </footer>

        </main>

    </div>

    </body>
    </html>
<x-guest-layout>

<div class="w-full">

    <h2 style="color:white;font-size:34px;font-weight:700;margin-bottom:8px;">
        Create Account
    </h2>

    <p style="color:#9ca3af;margin-bottom:35px;">
        Join NovaMind AI and start chatting.
    </p>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- Name -->

        <div style="margin-bottom:20px;">

            <label style="color:#cbd5e1;font-size:14px;">
                Full Name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"

                style="
                width:100%;
                margin-top:8px;
                padding:16px;
                background:#0f172a;
                border:1px solid #334155;
                border-radius:14px;
                color:white;
                outline:none;
                ">

            <x-input-error :messages="$errors->get('name')" class="mt-2"/>

        </div>





        <!-- Email -->

        <div style="margin-bottom:20px;">

            <label style="color:#cbd5e1;font-size:14px;">
                Email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"

                style="
                width:100%;
                margin-top:8px;
                padding:16px;
                background:#0f172a;
                border:1px solid #334155;
                border-radius:14px;
                color:white;
                outline:none;
                ">

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>

        </div>






        <!-- Password -->

        <div style="margin-bottom:20px;">

            <label style="color:#cbd5e1;font-size:14px;">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"

                style="
                width:100%;
                margin-top:8px;
                padding:16px;
                background:#0f172a;
                border:1px solid #334155;
                border-radius:14px;
                color:white;
                outline:none;
                ">

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>

        </div>







        <!-- Confirm Password -->

        <div style="margin-bottom:30px;">

            <label style="color:#cbd5e1;font-size:14px;">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"

                style="
                width:100%;
                margin-top:8px;
                padding:16px;
                background:#0f172a;
                border:1px solid #334155;
                border-radius:14px;
                color:white;
                outline:none;
                ">

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>

        </div>






        <button

            type="submit"

            style="
            width:100%;
            padding:16px;
            background:linear-gradient(90deg,#2563eb,#3b82f6);
            border:none;
            border-radius:14px;
            color:white;
            font-size:17px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
            ">

            Create Account

        </button>





        <div style="text-align:center;margin-top:25px;">

            <span style="color:#9ca3af;">

                Already have an account?

            </span>

            <a

                href="{{ route('login') }}"

                style="
                color:#60a5fa;
                text-decoration:none;
                font-weight:600;
                ">

                Login

            </a>

        </div>

    </form>

</div>

</x-guest-layout>
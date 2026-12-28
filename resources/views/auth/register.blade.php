<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Account — Phish Fools</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

</head>


<body class="min-h-screen bg-[#06070b] text-white antialiased">


<!-- ================= BACKGROUND ================= -->

<div class="pointer-events-none fixed inset-0 overflow-hidden">

    <div
        class="absolute left-1/3 top-[-200px] h-[550px] w-[550px] rounded-full bg-violet-600/10 blur-[150px]"
    ></div>

    <div
        class="absolute bottom-[-200px] right-[-100px] h-[450px] w-[450px] rounded-full bg-cyan-500/5 blur-[140px]"
    ></div>

    <div
        class="absolute inset-0 opacity-[0.025]"
        style="
            background-image:
                linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
            background-size: 70px 70px;
        "
    ></div>

</div>



<!-- ================= NAVBAR ================= -->

<header class="relative z-10">

    <div class="mx-auto max-w-7xl px-6 py-5 lg:px-10">

        <div class="flex items-center justify-between">

            <a
                href="/"
                class="flex items-center gap-3"
            >

                <div
                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10"
                >

                    <svg
                        class="h-5 w-5 text-violet-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.5 12l1.7 1.7 3.6-3.6"
                        />

                    </svg>

                </div>


                <span
                    class="font-['Space_Grotesk'] text-lg font-semibold"
                >

                    Phish<span class="text-violet-400">Fools</span>

                </span>

            </a>


            <div class="flex items-center gap-2">

                <span
                    class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"
                ></span>

                <span
                    class="hidden text-xs uppercase tracking-widest text-zinc-600 sm:block"
                >
                    Protected environment
                </span>

            </div>

        </div>

    </div>

</header>



<!-- ================= MAIN ================= -->

<main
    class="relative z-10 flex min-h-[calc(100vh-90px)] items-center justify-center px-6 pb-16"
>

    <div class="w-full max-w-5xl">


        <!-- CARD -->

        <div
            class="overflow-hidden rounded-[2rem] border border-white/[0.08] bg-[#0b0d13]/90 shadow-2xl shadow-black/40 backdrop-blur-xl"
        >

            <div class="grid lg:grid-cols-2">


                <!-- ================= LEFT ================= -->

                <div
                    class="relative hidden border-r border-white/[0.07] p-10 lg:flex lg:flex-col lg:justify-between"
                >

                    <div>

                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.25em] text-violet-400"
                        >
                            Security first
                        </p>


                        <h1
                            class="mt-5 max-w-md font-['Space_Grotesk'] text-4xl font-semibold leading-tight tracking-tight"
                        >

                            Build your
                            <span class="text-zinc-500">
                                security perimeter.
                            </span>

                        </h1>


                        <p
                            class="mt-5 max-w-md text-sm leading-6 text-zinc-500"
                        >

                            Create an account protected by strong
                            credentials, secure sessions and adaptive
                            authentication.

                        </p>

                    </div>



                    <!-- SECURITY CHECKLIST -->

                    <div class="mt-12 space-y-3">

                        <p
                            class="mb-4 font-mono text-[10px] uppercase tracking-[0.2em] text-zinc-600"
                        >
                            Security layers
                        </p>


                        <div
                            class="flex items-center gap-4 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4"
                        >

                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-400/[0.06]"
                            >

                                <svg
                                    class="h-4 w-4 text-emerald-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M5 13l4 4L19 7"
                                    />

                                </svg>

                            </div>


                            <div>

                                <p class="text-sm font-medium">
                                    Strong credentials
                                </p>

                                <p class="text-xs text-zinc-600">
                                    Password policy enforced
                                </p>

                            </div>

                        </div>



                        <div
                            class="flex items-center gap-4 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4"
                        >

                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-400/[0.06]"
                            >

                                <svg
                                    class="h-4 w-4 text-violet-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                                    />

                                </svg>

                            </div>


                            <div>

                                <p class="text-sm font-medium">
                                    Password hashing
                                </p>

                                <p class="text-xs text-zinc-600">
                                    Credentials never stored as plaintext
                                </p>

                            </div>

                        </div>



                        <div
                            class="flex items-center gap-4 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4"
                        >

                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-400/[0.06]"
                            >

                                <svg
                                    class="h-4 w-4 text-cyan-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M9 12l2 2 4-4m5-3v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4 7 4z"
                                    />

                                </svg>

                            </div>


                            <div>

                                <p class="text-sm font-medium">
                                    Threat monitoring
                                </p>

                                <p class="text-xs text-zinc-600">
                                    Suspicious activity detection
                                </p>

                            </div>

                        </div>

                    </div>



                    <p
                        class="mt-8 font-mono text-[9px] uppercase tracking-[0.15em] text-zinc-700"
                    >
                        Protected authentication environment
                    </p>

                </div>



                <!-- ================= RIGHT ================= -->

                <div class="p-8 sm:p-12 lg:p-14">


                    <!-- HEADER -->

                    <div>

                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.25em] text-violet-400"
                        >
                            New account
                        </p>


                        <h2
                            class="mt-3 font-['Space_Grotesk'] text-3xl font-semibold tracking-tight"
                        >
                            Create your account.
                        </h2>


                        <p class="mt-2 text-sm text-zinc-500">
                            Set up your secure identity in Phish Fools.
                        </p>

                    </div>



                    <!-- FORM -->

                    <form
                        method="POST"
                        action="{{ route('register') }}"
                        class="mt-8 space-y-5"
                    >

                        @csrf


                        <!-- NAME -->

                        <div>

                            <label
                                for="name"
                                class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                            >
                                Full name
                            </label>


                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Your name"
                                class="mt-2 w-full rounded-xl border border-white/[0.08] bg-white/[0.03] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                            >


                            @error('name')

                                <p class="mt-2 text-xs text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>



                        <!-- EMAIL -->

                        <div>

                            <label
                                for="email"
                                class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                            >
                                Email address
                            </label>


                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="you@example.com"
                                class="mt-2 w-full rounded-xl border border-white/[0.08] bg-white/[0.03] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                            >


                            @error('email')

                                <p class="mt-2 text-xs text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>



                        <!-- PASSWORD -->

                        <div>

                            <label
                                for="password"
                                class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                            >
                                Password
                            </label>


                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a strong password"
                                class="mt-2 w-full rounded-xl border border-white/[0.08] bg-white/[0.03] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                            >


                            <!-- PASSWORD RULES -->

                            <div class="mt-3 grid grid-cols-2 gap-2">

                                <div
                                    id="length-rule"
                                    class="text-[11px] text-zinc-600"
                                >
                                    ○ 12+ characters
                                </div>

                                <div
                                    id="upper-rule"
                                    class="text-[11px] text-zinc-600"
                                >
                                    ○ Uppercase letter
                                </div>

                                <div
                                    id="number-rule"
                                    class="text-[11px] text-zinc-600"
                                >
                                    ○ Number
                                </div>

                                <div
                                    id="special-rule"
                                    class="text-[11px] text-zinc-600"
                                >
                                    ○ Special character
                                </div>

                            </div>


                            @error('password')

                                <p class="mt-2 text-xs text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>



                        <!-- CONFIRM PASSWORD -->

                        <div>

                            <label
                                for="password_confirmation"
                                class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                            >
                                Confirm password
                            </label>


                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Repeat your password"
                                class="mt-2 w-full rounded-xl border border-white/[0.08] bg-white/[0.03] px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                            >

                        </div>



                        <!-- SUBMIT -->

                        <button
                            type="submit"
                            class="group flex w-full items-center justify-center rounded-xl bg-violet-500 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition hover:bg-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/30"
                        >

                            Create secure account

                            <svg
                                class="ml-2 h-4 w-4 transition group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14m-5-5l5 5-5 5"
                                />

                            </svg>

                        </button>

                    </form>



                    <!-- LOGIN -->

                    <div class="mt-8 text-center">

                        <p class="text-sm text-zinc-500">

                            Already have an account?

                            <a
                                href="{{ route('login') }}"
                                class="ml-1 font-medium text-violet-400 transition hover:text-violet-300"
                            >
                                Sign in
                            </a>

                        </p>

                    </div>


                    <!-- SECURITY -->

                    <div
                        class="mt-7 flex items-center justify-center gap-2 text-[10px] uppercase tracking-widest text-zinc-700"
                    >

                        <svg
                            class="h-3 w-3"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                            />

                        </svg>

                        Your credentials are protected

                    </div>

                </div>

            </div>

        </div>


        <div class="mt-6 text-center">

            <a
                href="/"
                class="text-xs text-zinc-600 transition hover:text-zinc-400"
            >
                ← Back to Phish Fools
            </a>

        </div>

    </div>

</main>



<!-- ================= PASSWORD UI ================= -->

<script>

const password = document.getElementById('password');

password.addEventListener('input', function () {

    const value = password.value;

    const rules = {

        'length-rule':
            value.length >= 12,

        'upper-rule':
            /[A-Z]/.test(value),

        'number-rule':
            /[0-9]/.test(value),

        'special-rule':
            /[^A-Za-z0-9]/.test(value)

    };


    Object.entries(rules).forEach(([id, valid]) => {

        const element = document.getElementById(id);

        if (valid) {

            element.classList.remove('text-zinc-600');

            element.classList.add('text-emerald-400');

            element.textContent =
                element.textContent.replace('○', '✓');

        } else {

            element.classList.remove('text-emerald-400');

            element.classList.add('text-zinc-600');

            element.textContent =
                element.textContent.replace('✓', '○');

        }

    });

});

</script>


</body>

</html>
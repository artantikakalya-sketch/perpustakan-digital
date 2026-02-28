<x-guest-layout>

<div class="min-h-screen flex items-center justify-center bg-[#FFEEDE]">

    <div class="w-full max-w-6xl grid md:grid-cols-2 items-center">

        <!-- LEFT IMAGE -->
        <div class="hidden md:flex justify-center relative">

            <img src="{{ asset('images/login.png') }}" class="w-[420px]">
        </div>


        <!-- RIGHT CARD -->
        <div class="flex justify-center">

            <div class="bg-[#bfae9f] rounded-3xl px-12 py-14 w-[420px]">

                <h2 class="text-3xl font-bold text-[#493129] mb-10">
                    Login
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-lg text-[#493129] mb-2">
                            Email:
                        </label>
                        <input type="email" name="email" required
                            class="w-full h-11 bg-[#ece7e2] rounded border-none focus:ring-0">
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="block text-lg text-[#493129] mb-2">
                            Password:
                        </label>
                        <input type="password" name="password" required
                            class="w-full h-11 bg-[#ece7e2] rounded border-none focus:ring-0">
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full py-3 mt-6 rounded-full bg-[#2e2e2e] text-white text-lg font-semibold">
                        LOGIN
                    </button>
                </form>

                <!-- SIGN UP -->
                <p class="text-center mt-6 text-[#493129] text-sm">
                    Tidak punya akun?
                    <a href="{{ route('register') }}" class="text-blue-600 font-semibold">
                        SIGN UP NOW
                    </a>
                </p>

            </div>
        </div>

    </div>
</div>

</x-guest-layout>

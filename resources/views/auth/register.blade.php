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
                        Register
                    </h2>

                    @if ($errors->any())
                        <div class="bg-red-200 text-red-800 p-3 rounded mb-4 text-sm">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf

                        <!-- USERNAME -->
                        <div>
                            <label class="block text-lg text-[#493129] mb-2">
                                Username:
                            </label>
                            <input type="text" name="name" required
                                class="w-full h-11 bg-[#ece7e2] rounded border-none focus:ring-0">
                        </div>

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

                        <!-- CONFIRM PASSWORD -->
                        <div>
                            <label class="block text-lg text-[#493129] mb-2">
                                Konfirmasi Password:
                            </label>
                            <input type="password" name="password_confirmation" required
                                class="w-full h-11 bg-[#ece7e2] rounded border-none focus:ring-0">
                        </div>

                        <!-- BUTTON -->
                        <button type="submit"
                            class="w-full py-3 mt-6 rounded-full bg-[#2e2e2e] text-white text-lg font-semibold">
                            SIGN UP NOW
                        </button>
                    </form>

                    <!-- LOGIN LINK -->
                    <p class="text-center mt-6 text-[#493129] text-sm">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-blue-600 font-semibold">
                            LOGIN
                        </a>
                    </p>

                </div>
            </div>

        </div>
    </div>

    </x-guest-layout>

<x-layout>
    <x-slot:title>
        Sign In
    </x-slot:title>

    <div class="hero min-h-[calc(100vh-16rem)]">
        <div class="hero-content flex-col">
            <div class="card w-96 bg-base-100">
                <div class="card-body">
                    <h1 class="text-3xl font-bold text-center mb-6">Welcome Back</h1>

                    <form method="POST" action="/login">
                        @csrf               
                        
                        <!-- Email Address -->
                        <label class="floating-label mb-6">
                            <input type="email" name="email" id="email" placeholder="mail@example.com" value="{{ old('email') }}" class="input input-bordered @error('email') input-error @enderror" required>
                            <span class="label-text">Email</span>
                        </label>


                        <!-- Password -->
                        <div class="floating-label mb-6">
                            <input type="password" name="password" id="password" placeholder="********" class="input input-bordered @error('password') input-error @enderror" required>
                            <span class="label-text">Password</span>                     
                        </div>

                        <!-- Remember Me -->
                        <div class="form-control mb-6">
                            <label class="label cursor-pointer justify-start gap-3">
                                <input type="checkbox" name="remember"
                                    id="remember" value="1"
                                    class="checkbox checkbox-primary checkbox-sm"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <span class="label-text">Remember me</span>
                            </label>
                        </div>

                        
                        @error('email')
                            <div class="label mt-4 mb-2">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror

                        @error('password')
                            <div class="label mt-4 mb-2">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror

                        <!-- Submit Button -->
                        <div class="form-control mt-8">
                            <button type="submit" class="btn btn-primary btn-sm w-full">
                                Register
                            </button>
                        </div>
                    </form>

                    <div class="divider">OR</div>
                    <p class="text-center text-sm">Don't have an account? <a href="/register" class="link link-primary">Register</a></p>



                </div>
            </div>
        </div>
    </div>
</x-layout>

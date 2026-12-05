<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Latest Chirps</h1>
        
        @forelse ($chirps as $chirp)
            <x-chirp :chirp="$chirp" />
        @empty
            <div class="hero min-h-[350px] rounded-2xl bg-base-200/50 px-6 py-12">
                <div class="hero-content text-center">
                    <div class="max-w-md">

                        <!-- Icon -->
                        <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-base-300/70">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-10 w-10 text-base-content/40"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.5">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h7m7-7H4m16 0l-4-4m4 4l-4 4" />
                            </svg>
                        </div>

                        <!-- Message -->
                        <h2 class="mb-2 text-2xl font-bold text-base-content">
                            No Data Available Yet!
                        </h2>

                        <p class="mx-auto max-w-sm text-sm leading-6 text-base-content/60">
                            There's nothing to display here at the moment.
                            Once data becomes available, it will appear here.
                        </p>

                    </div>
                </div>
            </div>
        @endforelse
    </div>  
</x-layout>


{{-- https://youtu.be/MOLZOXqaomM?t=4026 --}}
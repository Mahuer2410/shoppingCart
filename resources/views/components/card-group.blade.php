<div class="mt-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 min-h-screen">
        @foreach($cards as $card)
            @php $hasTitle = isset($card['title']); @endphp
            <div class="scale-100 p-6 {{ $card['bg'] ?? 'bg-white' }} dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500 {{ $hasTitle ? '' : 'flex-col items-center justify-center text-center' }}" @if(isset($card['style'])) style="{{ $card['style'] }}" @endif>
                <div>
                    @if($hasTitle)
                        <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">{{ $card['title'] }}</h2>
                    @endif
                    <p class="mt-4 text-gray-500 dark:text-white text-sm leading-relaxed">
                        {{ $card['content'] }}
                    </p>
                </div>
                @if(isset($card['icon']))
                    <div class="self-center shrink-0 w-6 h-6 mx-6">{!! $card['icon'] !!}</div>
                @endif
            </div>
        @endforeach
    </div>
</div>

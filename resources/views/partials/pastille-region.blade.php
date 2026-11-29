<li class="flex min-h-11 items-center gap-2 rounded-full bg-white px-4 text-[0.9375rem] shadow-[0_1px_3px_rgb(0_0_0/0.08)] {{ $region->cinemas_count ? '' : 'text-second' }}">
  {{ $region->nomReg }}
  @if ($region->cinemas_count)
    <span class="rounded-full bg-rouge px-2 text-[0.75rem] font-semibold text-white tabular-nums">{{ $region->cinemas_count }}</span>
  @endif
</li>

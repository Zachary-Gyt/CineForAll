<a href="{{ route('personnes.show', $personne->idPer) }}" class="appui group flex w-28 shrink-0 snap-start flex-col items-center gap-2 text-center">
  <x-avatar-personne :personne="$personne" class="size-20 text-lg group-hover:bg-black/15" />
  <span class="text-[0.9375rem] font-semibold leading-tight">{{ $personne->nomComplet() }}</span>
  <span class="text-[0.8125rem] text-second">{{ $role }}</span>
</a>

{{-- Square cells on a 1px gap, so the grid's own background draws the lines
     between them. Bled past the section padding to the frame rails, with a top
     line; the frame rule under the section is its bottom line. The cells are
     opaque, so on wide screens side borders stand in for the rails they cover. --}}
<div {{ $attributes->merge(['class' => '-mx-4 grid grid-cols-1 gap-px border-t border-zinc-200 bg-zinc-200 sm:-mx-6 md:grid-cols-12 lg:-mx-8 min-[1360px]:border-x dark:border-frame dark:bg-frame']) }}>{{ $slot }}</div>

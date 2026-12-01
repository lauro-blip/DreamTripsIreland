<section class="pk-band" aria-label="Why travel with us">
    <ul class="pk-band__grid">
        @foreach ([['Frame-289413', '24/7 Customer Support'], ['Frame-289413-1', 'Customizable Itineraries'], ['Frame-289413-2', 'Safety First Approaches'], ['Frame-289413-3', 'Experienced Local Guides']] as [$img, $label])
            <li><x-img :src="'images/wp/2024/09/'.$img.'.webp'" alt="" sizes="91px" /><span>{{ $label }}</span></li>
        @endforeach
    </ul>
</section>

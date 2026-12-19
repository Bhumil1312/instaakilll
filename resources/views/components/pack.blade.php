@props(['product', 'solo' => false, 'stick' => false])
{{-- Display the original packaging directly from the poster, at poster coordinates. --}}
@php
    [$bounds, $outline] = match ($product) {
        'spray' => ['393 188 458 1077',
            'M406 192L459 190L703 201Q727 201 753 220L839 292Q850 302 846 318Q843 333 825 334C715 335 731 401 734 449L726 446L728 489L713 490V500L728 502V513H713V536L728 543L747 589V606L741 608Q758 620 766 647Q771 656 760 666Q756 672 767 678Q777 682 795 744Q887 1045 799 1243Q791 1260 760 1260Q620 1267 489 1254Q477 1251 473 1237C441 1150 427 1000 462 895Q468 873 504 842Q525 820 529 789Q537 763 530 750Q522 732 533 716Q550 706 545 686Q536 666 547 654Q570 630 554 606L572 546L589 538V511H573V501L589 498V486H576L583 390L599 377L590 365H572L565 361L520 360Q499 423 443 479Q429 484 437 468Q481 396 490 309L499 291L403 288L397 267V203Q398 192 406 192Z'],
        'trans-gel', 'cho-gel' => ['514 362 215 759',
            'M517 366H722L725 379L714 395L712 409C688 464 684 754 673 923Q671 936 658 939L657 1001L640 1006L633 1040L623 1115Q612 1120 606 1115L597 1041L591 1005L574 998L573 935Q559 933 558 920C541 705 547 480 528 411Z'],
        'cho-in' => ['408 162 385 1084',
            'M651 195V179Q665 156 750 171Q767 174 761 193L749 196V497L790 501V516L759 522L764 992Q764 1002 732 1020V1054L723 1057V1101L719 1105L717 1227H705L699 1105L695 1101L694 1056L685 1052V1021Q652 1003 652 990L648 521L624 517V502L663 496V195Z
            M478 545H550V604L532 623V660H541V696Q582 718 582 735L578 1152L599 1179L601 1206L555 1242L511 1236Q430 1242 430 1217L411 1211L424 1176L448 1160L445 734Q445 722 486 696V662L496 660V624L479 604Z'],
        'trans-in' => ['374 175 390 1120',
            'M618 205V192Q628 170 724 181L740 194V207L724 213V522L760 524V537L735 539V1020Q735 1041 706 1052L704 1094L693 1098L690 1140L686 1261H671L669 1143L664 1133L663 1097L655 1093L651 1052Q622 1040 622 1020L619 538L594 537V524L633 522V212Z
            M437 590H510V649L490 667V702H499V738Q537 756 537 779V1222L558 1223L564 1258L521 1293L486 1283Q409 1291 397 1276L377 1271L387 1224L407 1212L405 778Q405 758 443 738V703H454V668L437 649Z'],
        'drop' => ['576 92 195 512',
            'M640 98Q670 92 703 98L715 166L723 179Q736 179 736 188L739 272L744 275L744 316L732 322Q766 331 766 365V577Q766 600 699 601Q591 604 586 583L580 365Q580 337 616 323L604 316L603 275L608 271L610 183L625 178L630 169Z'],
        'chalk' => ['82 653 768 523',
            'M84 694C85 647 194 642 211 687L214 1159Q171 1182 90 1162ZM225 962L251 919L775 917Q795 915 813 931L847 960L842 1156L228 1159Z'],
    };
    // Keep the injector separate from its refill so the tip can meet the gel.
    if ($solo && str_ends_with($product, '-in')) {
        $bounds = $product === 'trans-in' ? '592 175 170 1089' : '622 162 170 1069';
        $split = $product === 'trans-in' ? 522 : 497;
        $outline = explode("\n", $outline)[0];
    }
    if ($solo && $product === 'chalk') {
        $bounds = $stick ? '82 653 134 523' : '223 914 626 248';
    }
    $clip = 'pack-'.Illuminate\Support\Str::random(10);
@endphp
<svg {{ $attributes->class('pack') }} viewBox="{{ $bounds }}" aria-hidden="true">
  <defs><clipPath id="{{ $clip }}"><path d="{{ $outline }}"/></clipPath></defs>
  @isset($split)
    <defs>
      <clipPath id="{{ $clip }}-rod"><rect width="899" height="{{ $split }}"/></clipPath>
      <clipPath id="{{ $clip }}-barrel"><rect y="{{ $split - 1 }}" width="899" height="1000"/></clipPath>
    </defs>
    <g style="transform: translateY(var(--press, 0px))">
      <g clip-path="url(#{{ $clip }}-rod)">
        <image href="{{ asset("assets/posters/$product.jpeg") }}" clip-path="url(#{{ $clip }})"
               width="899" height="1599" preserveAspectRatio="none"/>
      </g>
    </g>
    <g clip-path="url(#{{ $clip }}-barrel)">
  @endisset
    <image href="{{ asset("assets/posters/$product.jpeg") }}" clip-path="url(#{{ $clip }})"
           width="899" height="1599" preserveAspectRatio="none"/>
  @isset($split)
    </g>
  @endisset
</svg>

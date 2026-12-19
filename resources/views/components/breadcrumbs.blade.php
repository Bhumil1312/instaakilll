@props(['crumbs'])
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol>
    @foreach($crumbs as $crumb)
      <li>
        @if($loop->last)
          <span aria-current="page">{{ $crumb['name'] }}</span>
        @else
          <a href="{{ url($crumb['path']) }}">{{ $crumb['name'] }}</a>
        @endif
      </li>
    @endforeach
  </ol>
</nav>

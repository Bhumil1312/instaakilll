<section class="section trade" id="trade">
  <div class="container">
    <p class="eyebrow">For business</p>
    <h2>Stock Instaakilll in your market.</h2>
    <div class="trade-options">
      <article>
        <x-icon name="carton"/>
        <h3>For wholesalers</h3>
        <p>Get carton rates, minimum order quantities and delivery options for your city.</p>
        <a class="button" href="{{ route('wholesale') }}">Wholesale supply <x-icon name="arrow"/></a>
        <button class="trade-quote" data-quote data-buyer="Wholesaler">Get wholesale prices <x-icon name="arrow"/></button>
      </article>
      <article>
        <x-icon name="shop"/>
        <h3>For retailers</h3>
        <p>Compare pack sizes, ask about current offers and plan a first order for your shop.</p>
        <a class="button" href="{{ route('retailers') }}">Retailer supply <x-icon name="arrow"/></a>
        <button class="trade-quote" data-quote data-buyer="Retailer">Get retailer prices <x-icon name="arrow"/></button>
      </article>
    </div>
  </div>
</section>

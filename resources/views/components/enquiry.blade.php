<dialog id="quote" aria-labelledby="quote-heading">
  <div class="quote-paper">
    <button type="button" class="circle close" data-close aria-label="Close quotation"><x-icon name="close"/></button>
    <header class="quote-top">
      <div>
        <p class="eyebrow">Instaakilll Pesticide</p>
        <h2 id="quote-heading" tabindex="-1">Quotation request</h2>
      </div>
      <div class="reference"><strong data-reference></strong><time></time></div>
    </header>
    <form data-whatsapp="{{ config('contact.whatsapp_products') }}" method="dialog">
      <fieldset>
        <legend>Buyer type</legend>
        <div class="choices">
          @foreach(['Wholesaler', 'Retailer', 'Other'] as $buyer)
            <label><input type="radio" name="buyer" value="{{ $buyer }}" required><span>{{ $buyer }}</span></label>
          @endforeach
        </div>
      </fieldset>
      <div class="requested-products">
        <div class="order-lines">
          <div class="order-line">
            <label class="product-picker">Product
              <select name="product">
                <option value="">Full range / help me choose</option>
                @foreach(config('showcase.products') as $id => $item)
                  <option value="{{ $id }}" data-sizes="{{ implode('|', $item['sizes'] ?? []) }}">{{ $item['format'] }} · {{ $item['name'] }}</option>
                @endforeach
                @stack('catalogue-options')
              </select>
            </label>
            <label>Pack size
              <select name="size"><option value="">All sizes</option></select>
            </label>
            <label>Quantity
              <input name="quantity" required type="number" inputmode="numeric" min="1" step="1" value="1">
            </label>
            <label>Unit
              <select name="unit"><option>Packs</option><option>Cartons</option></select>
            </label>
            <button type="button" class="remove-item" aria-label="Remove product"><x-icon name="close"/></button>
          </div>
        </div>
        <button type="button" class="add-item action"><x-icon name="plus"/>Add another product</button>
      </div>
      <div class="customer">
        <label>Your name
          <input name="name" autocomplete="name" placeholder="Full name" required pattern=".*\S.*" maxlength="80">
        </label>
        <label>Delivery city
          <input name="city" autocomplete="address-level2" placeholder="City" required pattern=".*\S.*" maxlength="80">
        </label>
        <label>Business (optional)
          <input name="business" autocomplete="organization" placeholder="Shop or company" maxlength="100">
        </label>
      </div>
      <label>Notes (optional)
        <textarea name="notes" rows="2" placeholder="Delivery requirements, pricing questions or other products" maxlength="500"></textarea>
      </label>
      <div class="quote-actions">
        <p>Review your request before sending. Our team will confirm rates and availability.</p>
        <button class="button" type="submit">Prepare request <x-icon name="arrow"/></button>
      </div>
    </form>
    <section class="review" hidden aria-label="Review quotation request">
      <div class="summary">
        <div>
          <small>Requested by</small>
          <h3 data-customer></h3>
          <p data-business></p>
          <p data-delivery></p>
        </div>
        <div class="stamp" role="status"><x-icon name="check"/>Ready to send</div>
      </div>
      <table>
        <thead><tr><th>Product</th><th>Pack size</th><th>Quantity</th></tr></thead>
        <tbody></tbody>
      </table>
      <p class="quote-notes"></p>
      <p class="quote-terms"></p>
      <div class="quote-contact">
        <img src="{{ asset('assets/images/Logo-without-BG.svg') }}" width="32" height="37" alt="">
        <div>Instaakilll Pesticide<p>{{ config('contact.phone') }} · {{ config('contact.email') }}</p></div>
      </div>
      <div class="quote-actions">
        <button type="button" class="action" data-edit>Edit request</button>
        <button type="button" class="action" data-print><x-icon name="print"/>Print / PDF</button>
        <a class="button" data-send target="_blank" rel="noopener noreferrer"><x-icon name="whatsapp"/>Open WhatsApp</a>
      </div>
      <p class="quote-disclaimer">Send the prepared message in WhatsApp to request prices. Your order is confirmed separately.</p>
    </section>
  </div>
  <div class="assembling" hidden role="status">
    <div class="tiny-paper"><x-icon name="shield"/><i></i><i></i><i></i><i></i></div>
    Preparing your quotation request…
  </div>
  <template id="quote-packs">
    @foreach(config('showcase.products') as $id => $item)
      <x-pack :product="$id" data-id="{{ $id }}"/>
    @endforeach
  </template>
</dialog>

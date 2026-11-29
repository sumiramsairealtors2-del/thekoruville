<div class="kv-faq__box">
  @foreach ($items as $item)
    <details class="kv-faq__item" name="{{ $group }}">
      <summary class="kv-faq__q">
        <span>{{ $item['question'] }}</span><i aria-hidden="true">+</i>
      </summary>
      <div class="kv-faq__a">
        <div>{!! $item['answer'] !!}</div>
      </div>
    </details>
  @endforeach
</div>

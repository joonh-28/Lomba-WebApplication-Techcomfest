<?php

test('faq page renders every question as an accordion', function () {
    $this->get(route('customer.faq'))
        ->assertOk()
        ->assertSee('Ada yang bisa')
        ->assertSee('Apa itu FlavorLand?')
        ->assertSee('Bagaimana cara memesan di FlavorLand?')
        ->assertSee('Bagaimana pembayaran dilakukan?')
        ->assertSee('Di mana pesanan saya diambil?')
        ->assertSee('Bagaimana cara membuka pesanan lama?')
        ->assertSee('aria-expanded="false"', false);
});

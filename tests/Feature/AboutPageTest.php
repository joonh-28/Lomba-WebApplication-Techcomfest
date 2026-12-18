<?php

test('about page renders the story, mission, and benefits', function () {
    $this->get(route('customer.about'))
        ->assertOk()
        ->assertSee('Tentang Kami')
        ->assertSee('Satu keranjang untuk menu dari gerai mana pun.')
        ->assertSee('Cerita kami')
        ->assertSee('Misi kami')
        ->assertSee('Kemudahan bagi pelanggan food court')
        ->assertSee('Kenapa memesan di FlavorLand?')
        ->assertSee('Temukan Foodcourt');
});

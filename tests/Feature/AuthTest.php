<?php

test('admin login page loads successfully', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertViewIs('admin.auth.login');
});

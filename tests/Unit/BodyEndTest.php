<?php

declare(strict_types=1);

use YoolabPopups\BodyEnd;

it('inserts markup before the last closing body tag', function () {
    $page = "<html><body><p>a</p><script>'</body>'</script>\n</BODY></html>";

    expect(BodyEnd::insert($page, '<template>x</template>'))
        ->toBe("<html><body><p>a</p><script>'</body>'</script>\n<template>x</template>\n</BODY></html>");
});

it('leaves pages without a body tag, or empty markup, untouched', function () {
    expect(BodyEnd::insert('{"json":true}', '<template>x</template>'))->toBe('{"json":true}')
        ->and(BodyEnd::insert('<html><body></body></html>', ''))->toBe('<html><body></body></html>');
});
